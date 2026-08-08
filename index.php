<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

$conn = getConnection();

// Stats for hero
$statsRes = $conn->query("SELECT
    (SELECT COUNT(*) FROM users WHERE role='student') AS students,
    (SELECT COUNT(*) FROM users WHERE role='recruiter') AS recruiters,
    (SELECT COUNT(*) FROM jobs WHERE status='active') AS jobs,
    (SELECT COUNT(*) FROM applications) AS applications
");
$stats = $statsRes->fetch_assoc();

// Featured Jobs (full-time)
$featJobs = $conn->query("SELECT j.id, j.title, j.job_type, j.location, j.salary, j.created_at, c.company_name FROM jobs j JOIN companies c ON j.company_id=c.id WHERE j.status='active' AND j.job_type!='internship' ORDER BY j.created_at DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

// Featured Internships
$featInterns = $conn->query("SELECT j.id, j.title, j.job_type, j.location, j.salary, j.created_at, c.company_name FROM jobs j JOIN companies c ON j.company_id=c.id WHERE j.status='active' AND j.job_type='internship' ORDER BY j.created_at DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

// Top Companies
$companies = $conn->query("SELECT c.id, c.company_name, c.location, c.industry, COUNT(j.id) AS job_count FROM companies c LEFT JOIN jobs j ON j.company_id=c.id AND j.status='active' GROUP BY c.id ORDER BY job_count DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Home - Find Jobs & Internships';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Launch Your <span>Career</span> With Confidence</h1>
        <p>Discover thousands of jobs and internships from top companies across India. Your next opportunity is just one click away.</p>
        <div class="hero-actions">
            <a href="jobs.php" class="btn-hero">Browse Jobs</a>
            <a href="internships.php" class="btn-hero-outline">Find Internships</a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="jobs.php" class="hero-search">
            <input type="text" name="keyword" placeholder="Search job title, skill, or company...">
            <button type="submit" class="btn">&#128269; Search</button>
        </form>

        <!-- Hero Stats -->
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="<?php echo (int)$stats['jobs']; ?>"><?php echo (int)$stats['jobs']; ?>+</div>
                <div class="hero-stat-label">Active Jobs</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="<?php echo (int)$stats['students']; ?>"><?php echo (int)$stats['students']; ?>+</div>
                <div class="hero-stat-label">Students Registered</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="<?php echo (int)$stats['recruiters']; ?>"><?php echo (int)$stats['recruiters']; ?>+</div>
                <div class="hero-stat-label">Partner Companies</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num" data-count="<?php echo (int)$stats['applications']; ?>"><?php echo (int)$stats['applications']; ?>+</div>
                <div class="hero-stat-label">Applications Submitted</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Jobs</h2>
            <p>Latest full-time opportunities from top employers</p>
            <div class="title-underline"></div>
        </div>
        <div class="grid-3">
            <?php foreach ($featJobs as $job): ?>
            <div class="card job-card">
                <div class="job-card-title"><?php echo htmlspecialchars($job['title']); ?></div>
                <div class="job-card-company">&#127970; <?php echo htmlspecialchars($job['company_name']); ?></div>
                <div class="job-card-meta">
                    <?php if ($job['location']): ?>
                        <span class="badge">&#128205; <?php echo htmlspecialchars($job['location']); ?></span>
                    <?php endif; ?>
                    <span class="badge badge-green"><?php echo ucfirst(htmlspecialchars($job['job_type'])); ?></span>
                </div>
                <?php if ($job['salary']): ?>
                    <p style="font-size:0.85rem;margin:6px 0;color:var(--primary);font-weight:600;">&#128181; <?php echo htmlspecialchars($job['salary']); ?></p>
                <?php endif; ?>
                <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline btn-sm" style="margin-top:10px;">View & Apply</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:32px;">
            <a href="jobs.php" class="btn btn-primary btn-lg">View All Jobs &#10148;</a>
        </div>
    </div>
</section>

<!-- Featured Internships -->
<section class="section" style="background:var(--bg-card);padding-top:64px;padding-bottom:64px;">
    <div class="container">
        <div class="section-title">
            <h2>Latest Internships</h2>
            <p>Gain real-world experience with top companies</p>
            <div class="title-underline"></div>
        </div>
        <div class="grid-3">
            <?php foreach ($featInterns as $job): ?>
            <div class="card job-card">
                <div class="job-card-title"><?php echo htmlspecialchars($job['title']); ?></div>
                <div class="job-card-company">&#127970; <?php echo htmlspecialchars($job['company_name']); ?></div>
                <div class="job-card-meta">
                    <?php if ($job['location']): ?>
                        <span class="badge">&#128205; <?php echo htmlspecialchars($job['location']); ?></span>
                    <?php endif; ?>
                    <span class="badge badge-purple">Internship</span>
                </div>
                <?php if ($job['salary']): ?>
                    <p style="font-size:0.85rem;margin:6px 0;color:var(--primary);font-weight:600;">&#128181; <?php echo htmlspecialchars($job['salary']); ?></p>
                <?php endif; ?>
                <a href="job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline btn-sm" style="margin-top:10px;">View & Apply</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:32px;">
            <a href="internships.php" class="btn btn-primary btn-lg">View All Internships &#10148;</a>
        </div>
    </div>
</section>

<!-- Top Companies -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Top Hiring Companies</h2>
            <p>Companies actively looking for talented students</p>
            <div class="title-underline"></div>
        </div>
        <div class="company-grid">
            <?php foreach ($companies as $co):
                $initials = strtoupper(substr($co['company_name'], 0, 2));
            ?>
            <div class="card company-card">
                <div class="company-logo-wrap"><?php echo htmlspecialchars($initials); ?></div>
                <div class="company-name"><?php echo htmlspecialchars($co['company_name']); ?></div>
                <div class="company-location"><?php echo htmlspecialchars($co['location'] ?? ''); ?></div>
                <?php if ($co['job_count']): ?>
                    <div style="margin-top:8px;">
                        <span class="badge badge-green"><?php echo $co['job_count']; ?> open position<?php echo $co['job_count'] > 1 ? 's' : ''; ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="section" style="background:var(--bg-card);padding-top:64px;padding-bottom:64px;">
    <div class="container">
        <div class="section-title">
            <h2>Career Connect by the Numbers</h2>
            <div class="title-underline"></div>
        </div>
        <div class="grid-4">
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)$stats['jobs']; ?>"><?php echo (int)$stats['jobs']; ?></div>
                <div class="stat-label">Active Job Listings</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)$stats['students']; ?>"><?php echo (int)$stats['students']; ?></div>
                <div class="stat-label">Registered Students</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)$stats['recruiters']; ?>"><?php echo (int)$stats['recruiters']; ?></div>
                <div class="stat-label">Partner Companies</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)$stats['applications']; ?>"><?php echo (int)$stats['applications']; ?></div>
                <div class="stat-label">Applications Submitted</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Find Your Dream Job?</h2>
        <p>Join thousands of students who have launched their careers with Career Connect.</p>
        <div class="cta-actions">
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-hero">Get Started — It's Free</a>
                <a href="jobs.php" class="btn btn-hero-outline">Browse Jobs</a>
            <?php else: ?>
                <a href="jobs.php" class="btn btn-hero">Browse Jobs</a>
                <a href="internships.php" class="btn btn-hero-outline">Find Internships</a>
            <?php endif; ?>
        </div>
    </div>
</section>
</main>

<?php require_once 'includes/footer.php'; ?>
