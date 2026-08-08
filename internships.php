<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

$conn = getConnection();

$keyword  = trim($_GET['keyword']  ?? '');
$location = trim($_GET['location'] ?? '');
$company  = trim($_GET['company']  ?? '');

$where  = ["j.status = 'active'", "j.job_type = 'internship'"];
$params = [];
$types  = '';

if ($keyword) {
    $where[]  = '(j.title LIKE ? OR j.description LIKE ?)';
    $kw = "%$keyword%";
    $params[] = $kw; $params[] = $kw;
    $types .= 'ss';
}
if ($location) {
    $where[]  = 'j.location LIKE ?';
    $params[] = "%$location%"; $types .= 's';
}
if ($company) {
    $where[]  = 'c.company_name LIKE ?';
    $params[] = "%$company%"; $types .= 's';
}

$whereClause = implode(' AND ', $where);
$sql = "SELECT j.*, c.company_name FROM jobs j JOIN companies c ON j.company_id = c.id WHERE $whereClause ORDER BY j.created_at DESC";

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$internships = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Internships';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero">
    <h1>Browse Internships</h1>
    <p>Kick-start your career with hands-on internship experience</p>
</div>

<div class="section">
    <div class="container">
        <form method="GET" action="internships.php" class="search-bar">
            <div class="form-group">
                <label class="form-label">Keyword</label>
                <input type="text" name="keyword" class="form-control" placeholder="Role, skill..."
                    value="<?php echo htmlspecialchars($keyword); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" placeholder="City or Remote"
                    value="<?php echo htmlspecialchars($location); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Company</label>
                <input type="text" name="company" class="form-control" placeholder="Company name"
                    value="<?php echo htmlspecialchars($company); ?>">
            </div>
            <button type="submit" class="btn btn-primary">&#128269; Search</button>
            <?php if ($keyword || $location || $company): ?>
                <a href="internships.php" class="btn btn-outline">&#10006; Clear</a>
            <?php endif; ?>
        </form>

        <p style="margin-bottom:20px;font-size:0.95rem;color:var(--text-muted);">
            Showing <strong><?php echo count($internships); ?></strong> internship<?php echo count($internships) !== 1 ? 's' : ''; ?>
        </p>

        <?php if (empty($internships)): ?>
            <div class="empty-state">
                <div class="empty-icon">&#128203;</div>
                <h3>No internships found</h3>
                <p>Try adjusting your search filters.</p>
                <a href="internships.php" class="btn btn-primary">View All Internships</a>
            </div>
        <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <?php foreach ($internships as $job): ?>
                <div class="card job-card" data-searchable>
                    <div class="job-card-header">
                        <div>
                            <div class="job-card-title"><?php echo htmlspecialchars($job['title']); ?></div>
                            <div class="job-card-company">&#127970; <?php echo htmlspecialchars($job['company_name']); ?></div>
                        </div>
                        <span class="badge badge-purple">Internship</span>
                    </div>
                    <div class="job-card-meta">
                        <?php if ($job['location']): ?>
                            <span class="badge">&#128205; <?php echo htmlspecialchars($job['location']); ?></span>
                        <?php endif; ?>
                        <?php if ($job['salary']): ?>
                            <span class="badge">&#128181; <?php echo htmlspecialchars($job['salary']); ?></span>
                        <?php endif; ?>
                        <?php if ($job['deadline']): ?>
                            <span class="badge badge-yellow">&#128197; Apply by <?php echo date('d M Y', strtotime($job['deadline'])); ?></span>
                        <?php endif; ?>
                    </div>
                    <p style="margin:10px 0 16px;font-size:0.92rem;color:var(--text-muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        <?php echo htmlspecialchars(substr($job['description'], 0, 200)); ?>...
                    </p>
                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                        <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline btn-sm">View Details</a>
                        <?php if (isStudent()): ?>
                            <a href="job-detail.php?id=<?php echo $job['id']; ?>#apply" class="btn btn-primary btn-sm">Apply Now &#10148;</a>
                        <?php elseif (!isLoggedIn()): ?>
                            <a href="login.php" class="btn btn-primary btn-sm">Login to Apply</a>
                        <?php endif; ?>
                        <small style="margin-left:auto;color:var(--text-muted);">Posted <?php echo date('d M Y', strtotime($job['created_at'])); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
