<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getRole();
    if ($role === 'student')   { header('Location: student/dashboard.php');   exit; }
    if ($role === 'recruiter') { header('Location: recruiter/dashboard.php'); exit; }
    if ($role === 'admin')     { header('Location: admin/dashboard.php');     exit; }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare('SELECT id, name, password, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $email;
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'student')   { header('Location: student/dashboard.php');   exit; }
            if ($user['role'] === 'recruiter') { header('Location: recruiter/dashboard.php'); exit; }
            if ($user['role'] === 'admin')     { header('Location: admin/dashboard.php');     exit; }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero" style="padding:40px 20px;">
    <h1>Welcome Back</h1>
    <p>Sign in to your Career Connect account</p>
</div>

<div class="section-sm">
    <div class="form-card">
        <div class="form-title">&#128274; Sign In</div>
        <div class="form-subtitle">Don't have an account? <a href="register.php">Register here</a></div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php echo flashHtml(); ?>

        <form method="POST" action="login.php" data-validate>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    data-required autocomplete="email">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Enter your password" data-required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In</button>
        </form>

        <div style="margin-top:24px;padding:16px;background:var(--bg);border-radius:8px;border:1px solid var(--border);">
            <p style="font-size:0.82rem;font-weight:700;color:var(--text);margin-bottom:8px;">&#128273; Demo Credentials</p>
            <p style="font-size:0.8rem;margin:0;">
                <strong>Admin:</strong> admin@careerconnect.com / admin123<br>
                <strong>Recruiter:</strong> recruiter@careerconnect.com / recruiter123<br>
                <strong>Student:</strong> student@careerconnect.com / student123
            </p>
        </div>
    </div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
