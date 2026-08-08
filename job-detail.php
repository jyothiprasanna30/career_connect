<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

$id   = (int)($_GET['id'] ?? 0);
$conn = getConnection();

$stmt = $conn->prepare("SELECT j.*, c.company_name, c.description AS company_desc, c.website, c.location AS company_location, c.industry, c.id AS company_id FROM jobs j JOIN companies c ON j.company_id = c.id WHERE j.id = ? AND j.status = 'active'");
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: jobs.php');
    exit;
}

// Company reviews
$rStmt = $conn->prepare("SELECT r.rating, r.comment, r.created_at, u.name AS reviewer FROM reviews r JOIN users u ON r.student_id = u.id WHERE r.company_id = ? ORDER BY r.created_at DESC LIMIT 5");
$rStmt->bind_param('i', $job['company_id']);
$rStmt->execute();
$reviews = $rStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rStmt->close();

$avgRes = $conn->prepare("SELECT ROUND(AVG(rating),1) AS avg_rating, COUNT(*) AS total FROM reviews WHERE company_id = ?");
$avgRes->bind_param('i', $job['company_id']);
$avgRes->execute();
$ratingData = $avgRes->get_result()->fetch_assoc();
$avgRes->close();

// Check if already applied
$alreadyApplied = false;
if (isStudent()) {
    $aStmt = $conn->prepare("SELECT id FROM applications WHERE student_id = ? AND job_id = ?");
    $aStmt->bind_param('ii', $_SESSION['user_id'], $id);
    $aStmt->execute();
    $aStmt->store_result();
    $alreadyApplied = $aStmt->num_rows > 0;
    $aStmt->close();
}

// Handle application
$applyMsg  = '';
$applyType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isStudent() && isset($_POST['apply'])) {
    if ($alreadyApplied) {
        $applyMsg  = 'You have already applied to this position.';
        $applyType = 'warning';
    } else {
        $coverNote = trim($_POST['cover_note'] ?? '');
        $ins = $conn->prepare("INSERT INTO applications (student_id, job_id, cover_note) VALUES (?, ?, ?)");
        $ins->bind_param('iis', $_SESSION['user_id'], $id, $coverNote);
        if ($ins->execute()) {
            $alreadyApplied = true;
            $applyMsg  = 'Application submitted successfully! The recruiter will review it soon.';
            $applyType = 'success';
        } else {
            $applyMsg  = 'Failed to submit application. Please try again.';
            $applyType = 'error';
        }
        $ins->close();
    }
}

// Handle review submission
$reviewMsg  = '';
$reviewType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isStudent() && isset($_POST['submit_review'])) {
    $rating  = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($rating < 1 || $rating > 5) {
        $reviewMsg = 'Please select a rating between 1 and 5.'; $reviewType = 'error';
    } else {
        $rIns = $conn->prepare("INSERT INTO reviews (student_id, company_id, rating, comment) VALUES (?, ?, ?, ?)");
        $rIns->bind_param('iiis', $_SESSION['user_id'], $job['company_id'], $rating, $comment);
        if ($rIns->execute()) {
            $reviewMsg = 'Review submitted!'; $reviewType = 'success';
        } else {
            $reviewMsg = 'Could not submit review.'; $reviewType = 'error';
        }
        $rIns->close();
    }
}

$pageTitle = htmlspecialchars($job['title']);
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="section">
<div class="container">
    <div class="breadcrumb">
        <a href="<?php echo $job['job_type'] === 'internship' ? 'internships.php' : 'jobs.php'; ?>">
            ← <?php echo $job['job_type'] === 'internship' ? 'Internships' : 'Jobs'; ?>
        </a>
        <span>/</span>
        <span><?php echo htmlspecialchars($job['title']); ?></span>
    </div>

    <div class="grid-2" style="gap:28px;align-items:start;">
        <!-- Left: Job Details -->
        <div>
            <div class="card" style="margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                    <div>
                        <h1 style="font-size:1.6rem;margin-bottom:6px;"><?php echo htmlspecialchars($job['title']); ?></h1>
                        <div style="font-size:1rem;color:var(--primary);font-weight:600;">&#127970; <?php echo htmlspecialchars($job['company_name']); ?></div>
                    </div>
                    <span class="badge badge-green"><?php echo ucfirst(htmlspecialchars($job['job_type'])); ?></span>
                </div>
                <div class="job-card-meta" style="margin-bottom:20px;">
                    <?php if ($job['location']): ?>
                        <span class="badge">&#128205; <?php echo htmlspecialchars($job['location']); ?></span>
                    <?php endif; ?>
                    <?php if ($job['salary']): ?>
                        <span class="badge">&#128181; <?php echo htmlspecialchars($job['salary']); ?></span>
                    <?php endif; ?>
                    <?php if ($job['deadline']): ?>
                        <span class="badge badge-yellow">&#128197; Deadline: <?php echo date('d M Y', strtotime($job['deadline'])); ?></span>
                    <?php endif; ?>
                    <span class="badge badge-blue">&#128197; Posted: <?php echo date('d M Y', strtotime($job['created_at'])); ?></span>
                </div>
                <h4 style="margin-bottom:8px;">Job Description</h4>
                <p style="white-space:pre-line;color:var(--text-muted);"><?php echo htmlspecialchars($job['description']); ?></p>
                <?php if ($job['requirements']): ?>
                    <h4 style="margin:16px 0 8px;">Requirements</h4>
                    <p style="white-space:pre-line;color:var(--text-muted);"><?php echo htmlspecialchars($job['requirements']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Company Info -->
            <div class="card" style="margin-bottom:20px;">
                <h4 style="margin-bottom:14px;">About <?php echo htmlspecialchars($job['company_name']); ?></h4>
                <?php if ($job['company_desc']): ?>
                    <p style="color:var(--text-muted);"><?php echo htmlspecialchars($job['company_desc']); ?></p>
                <?php endif; ?>
                <div class="job-card-meta">
                    <?php if ($job['company_location']): ?>
                        <span class="badge">&#128205; <?php echo htmlspecialchars($job['company_location']); ?></span>
                    <?php endif; ?>
                    <?php if ($job['industry']): ?>
                        <span class="badge badge-blue">&#127970; <?php echo htmlspecialchars($job['industry']); ?></span>
                    <?php endif; ?>
                    <?php if ($job['website']): ?>
                        <a href="<?php echo htmlspecialchars($job['website']); ?>" target="_blank" class="badge" style="text-decoration:none;">&#127760; Visit Website</a>
                    <?php endif; ?>
                </div>
                <?php if ($ratingData['total'] > 0): ?>
                    <div style="margin-top:12px;display:flex;align-items:center;gap:10px;">
                        <span class="rating-avg"><?php echo $ratingData['avg_rating']; ?></span>
                        <div>
                            <div class="stars"><?php echo str_repeat('★', round($ratingData['avg_rating'])) . str_repeat('☆', 5 - round($ratingData['avg_rating'])); ?></div>
                            <small style="color:var(--text-muted);"><?php echo $ratingData['total']; ?> review<?php echo $ratingData['total'] > 1 ? 's' : ''; ?></small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Reviews -->
            <?php if (!empty($reviews)): ?>
            <div class="card">
                <h4 style="margin-bottom:16px;">&#11088; Company Reviews</h4>
                <?php foreach ($reviews as $rv): ?>
                <div style="padding:14px 0;border-bottom:1px solid var(--border);">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                        <strong style="font-size:0.93rem;"><?php echo htmlspecialchars($rv['reviewer']); ?></strong>
                        <span class="stars" style="font-size:0.9rem;"><?php echo str_repeat('★', $rv['rating']) . str_repeat('☆', 5 - $rv['rating']); ?></span>
                    </div>
                    <?php if ($rv['comment']): ?>
                        <p style="margin:0;font-size:0.87rem;color:var(--text-muted);"><?php echo htmlspecialchars($rv['comment']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Apply Panel -->
        <div style="position:sticky;top:calc(var(--nav-height) + 16px);">
            <?php if (isStudent()): ?>
            <div class="card" id="apply" style="margin-bottom:20px;">
                <h3 style="margin-bottom:16px;">Apply for This Position</h3>
                <?php if ($applyMsg): ?>
                    <div class="alert alert-<?php echo $applyType; ?>"><?php echo htmlspecialchars($applyMsg); ?></div>
                <?php endif; ?>
                <?php if ($alreadyApplied): ?>
                    <div class="alert alert-success">&#10003; You have applied to this position.</div>
                    <a href="student/applications.php" class="btn btn-outline btn-block">View My Applications</a>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Cover Note (Optional)</label>
                            <textarea name="cover_note" class="form-control" rows="4"
                                placeholder="Briefly explain why you're a great fit..."></textarea>
                        </div>
                        <button type="submit" name="apply" class="btn btn-primary btn-block btn-lg">Submit Application &#10148;</button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Submit Review -->
            <div class="card">
                <h4 style="margin-bottom:14px;">&#11088; Leave a Review for <?php echo htmlspecialchars($job['company_name']); ?></h4>
                <?php if ($reviewMsg): ?>
                    <div class="alert alert-<?php echo $reviewType; ?>"><?php echo htmlspecialchars($reviewMsg); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-control">
                            <option value="">-- Select --</option>
                            <?php for ($i=5;$i>=1;$i--): ?>
                                <option value="<?php echo $i; ?>"><?php echo str_repeat('★',$i) . ' (' . $i . ')'; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Comment (Optional)</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Your experience..."></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="btn btn-outline btn-block">Submit Review</button>
                </form>
            </div>
            <?php else: ?>
            <div class="card" id="apply">
                <h3 style="margin-bottom:12px;">Interested in this role?</h3>
                <p>Login as a student to apply and leave reviews.</p>
                <a href="login.php" class="btn btn-primary btn-block">Login to Apply</a>
                <a href="register.php" class="btn btn-outline btn-block" style="margin-top:8px;">Create Account</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
