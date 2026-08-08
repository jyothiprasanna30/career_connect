<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

// Fetch stats for about page
$conn = getConnection();
$stats = [];
$res = $conn->query("SELECT
    (SELECT COUNT(*) FROM users WHERE role='student') AS students,
    (SELECT COUNT(*) FROM users WHERE role='recruiter') AS recruiters,
    (SELECT COUNT(*) FROM jobs WHERE status='active') AS jobs,
    (SELECT COUNT(*) FROM applications) AS applications
");
if ($res) $stats = $res->fetch_assoc();

$pageTitle = 'About Us';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero">
    <h1>About Career Connect</h1>
    <p>Bridging the gap between talented students and top employers across India</p>
</div>

<div class="section">
    <div class="container">

        <!-- Mission Section -->
        <div class="grid-2" style="gap:48px;align-items:center;margin-bottom:64px;">
            <div>
                <h2 style="margin-bottom:16px;">Our Mission</h2>
                <p>Career Connect was built with a single mission: to make quality job and internship opportunities accessible to every student and fresh graduate across India.</p>
                <p>We believe that talent is everywhere — but opportunities are not. Our platform levels the playing field by connecting ambitious students directly with companies that value potential over pedigree.</p>
                <a href="register.php" class="btn btn-primary">Join Career Connect</a>
            </div>
            <div class="card card-glass" style="padding:32px;text-align:center;">
                <div style="font-size:4rem;margin-bottom:16px;">&#127891;</div>
                <h3 style="color:var(--primary);">Empowering Careers</h3>
                <p>From resume building to job applications, we support students at every step of their career journey.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="section-title">
            <h2>Career Connect by the Numbers</h2>
            <div class="title-underline"></div>
        </div>
        <div class="grid-4" style="margin-bottom:64px;">
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)($stats['students'] ?? 0); ?>"><?php echo (int)($stats['students'] ?? 0); ?>+</div>
                <div class="stat-label">Registered Students</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)($stats['recruiters'] ?? 0); ?>"><?php echo (int)($stats['recruiters'] ?? 0); ?>+</div>
                <div class="stat-label">Partner Companies</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)($stats['jobs'] ?? 0); ?>"><?php echo (int)($stats['jobs'] ?? 0); ?>+</div>
                <div class="stat-label">Active Listings</div>
            </div>
            <div class="card stat-card">
                <div class="stat-number" data-count="<?php echo (int)($stats['applications'] ?? 0); ?>"><?php echo (int)($stats['applications'] ?? 0); ?>+</div>
                <div class="stat-label">Applications Submitted</div>
            </div>
        </div>

        <!-- Values -->
        <div class="section-title">
            <h2>Our Values</h2>
            <div class="title-underline"></div>
        </div>
        <div class="grid-3" style="margin-bottom:64px;">
            <div class="card text-center" style="padding:32px;">
                <div style="font-size:2.5rem;margin-bottom:16px;">&#127919;</div>
                <h3>Transparency</h3>
                <p>Honest job listings, clear requirements, and straightforward processes with no hidden fees.</p>
            </div>
            <div class="card text-center" style="padding:32px;">
                <div style="font-size:2.5rem;margin-bottom:16px;">&#128161;</div>
                <h3>Empowerment</h3>
                <p>We give students the tools and visibility they need to stand out in a competitive job market.</p>
            </div>
            <div class="card text-center" style="padding:32px;">
                <div style="font-size:2.5rem;margin-bottom:16px;">&#129309;</div>
                <h3>Community</h3>
                <p>Building a trusted community where students and employers grow together.</p>
            </div>
        </div>

        <!-- Team / Story -->
        <div class="card" style="padding:40px;text-align:center;max-width:720px;margin:0 auto;">
            <h3 style="margin-bottom:16px;">Built for Students, by Students</h3>
            <p>Career Connect started as a college final-year project to solve a real problem — students struggling to find genuine, local job and internship opportunities. Today it serves thousands of students and hundreds of companies across India.</p>
            <a href="contact.php" class="btn btn-outline mt-2">Get In Touch</a>
        </div>

    </div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
