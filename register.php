<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

if (isLoggedIn()) { header('Location: index.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $role     = $_POST['role'] ?? 'student';

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['student', 'recruiter'])) {
        $error = 'Invalid role selected.';
    } else {
        $conn = getConnection();

        // Check email exists
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An account with this email already exists.';
            $stmt->close();
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $name, $email, $hash, $role);

            if ($stmt->execute()) {
                $userId = $stmt->insert_id;
                $stmt->close();

                // Create profile record
                if ($role === 'student') {
                    $stmt2 = $conn->prepare('INSERT INTO student_profiles (user_id) VALUES (?)');
                    $stmt2->bind_param('i', $userId);
                    $stmt2->execute();
                    $stmt2->close();
                } elseif ($role === 'recruiter') {
                    $stmt2 = $conn->prepare('INSERT INTO companies (user_id, company_name) VALUES (?, ?)');
                    $defaultName = $name . "'s Company";
                    $stmt2->bind_param('is', $userId, $defaultName);
                    $stmt2->execute();
                    $stmt2->close();
                }

                setFlash('success', 'Account created! Please log in.');
                header('Location: login.php');
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
                $stmt->close();
            }
        }
    }
}

$pageTitle = 'Register';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero" style="padding:40px 20px;">
    <h1>Create Your Account</h1>
    <p>Join thousands of students and recruiters on Career Connect</p>
</div>

<div class="section-sm">
    <div class="form-card" style="max-width:560px;">
        <div class="form-title">&#128221; Register</div>
        <div class="form-subtitle">Already have an account? <a href="login.php">Login here</a></div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" data-validate>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Your full name"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    data-required data-min-length="3">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    data-required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" id="regPassword" name="password" class="form-control"
                        placeholder="Min 6 characters" data-required data-min-length="6">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control"
                        placeholder="Re-enter password" data-required data-match-field="regPassword">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">I am a</label>
                <div style="display:flex;gap:12px;margin-top:4px;">
                    <label style="flex:1;cursor:pointer;">
                        <input type="radio" name="role" value="student"
                            <?php echo (!isset($_POST['role']) || $_POST['role']==='student') ? 'checked' : ''; ?>>
                        <span style="display:flex;align-items:center;gap:8px;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-weight:600;font-size:0.93rem;transition:all 0.2s;" class="role-option">
                            &#127891; Student / Graduate
                        </span>
                    </label>
                    <label style="flex:1;cursor:pointer;">
                        <input type="radio" name="role" value="recruiter"
                            <?php echo (isset($_POST['role']) && $_POST['role']==='recruiter') ? 'checked' : ''; ?>>
                        <span style="display:flex;align-items:center;gap:8px;padding:12px 16px;border:1.5px solid var(--border);border-radius:8px;font-weight:600;font-size:0.93rem;transition:all 0.2s;" class="role-option">
                            &#127970; Recruiter / Company
                        </span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Create Account</button>
        </form>
    </div>
</div>
</main>

<style>
input[type="radio"] { display: none; }
input[type="radio"]:checked + .role-option { border-color: var(--primary); background: var(--primary-glass); color: var(--primary); }
</style>

<?php require_once 'includes/footer.php'; ?>
