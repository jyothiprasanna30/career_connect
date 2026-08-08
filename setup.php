<?php
/**
 * Career Connect - First-Run Setup Script
 * =========================================
 * Run this ONCE after importing career_connect.sql to set
 * the demo account passwords to the documented credentials.
 *
 * Usage: http://localhost/CareerConnect/setup.php
 *
 * Delete or restrict this file after running it in production.
 */

require_once 'config/database.php';
require_once 'config/connection.php';

// Demo credentials — matches README.md
$accounts = [
    ['admin@careerconnect.com',     'admin123'],
    ['recruiter@careerconnect.com', 'recruiter123'],
    ['student@careerconnect.com',   'student123'],
    // Extra sample accounts all use their role + '123'
    ['amit.verma@techcorp.com',     'recruiter123'],
    ['sunita@infosolutions.in',     'recruiter123'],
    ['anjali.singh@gmail.com',      'student123'],
    ['karan.mehta@gmail.com',       'student123'],
    ['pooja.patel@gmail.com',       'student123'],
    ['vikram.nair@gmail.com',       'student123'],
    ['meera.joshi@gmail.com',       'student123'],
    ['deepak.tiwari@gmail.com',     'student123'],
    ['sneha.gupta@gmail.com',       'student123'],
    ['arjun.reddy@gmail.com',       'student123'],
    ['neha.sharma@gmail.com',       'student123'],
];

$conn    = getConnection();
$updated = 0;
$errors  = [];

foreach ($accounts as [$email, $plain]) {
    $hash = password_hash($plain, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
    $stmt->bind_param('ss', $hash, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $updated++;
    } elseif ($stmt->affected_rows === 0) {
        $errors[] = "No account found for: $email (may already be correct)";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Career Connect</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div style="max-width:640px;margin:60px auto;padding:0 20px;">
    <div class="card" style="text-align:center;padding:40px;">
        <div style="font-size:3rem;margin-bottom:16px;">&#9989;</div>
        <h2 style="color:var(--primary);margin-bottom:8px;">Setup Complete</h2>
        <p>Successfully updated <strong><?php echo $updated; ?></strong> account password<?php echo $updated !== 1 ? 's' : ''; ?>.</p>

        <?php if ($errors): ?>
        <div class="alert alert-warning" style="text-align:left;margin-top:16px;">
            <strong>Notes:</strong><br>
            <?php foreach ($errors as $e): ?>
                &bull; <?php echo htmlspecialchars($e); ?><br>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="background:var(--bg);border-radius:8px;padding:20px;text-align:left;margin-top:20px;border:1px solid var(--border);">
            <h4 style="margin-bottom:12px;">&#128273; Demo Login Credentials</h4>
            <table style="width:100%;font-size:0.9rem;border-collapse:collapse;">
                <tr style="border-bottom:1px solid var(--border);">
                    <th style="padding:6px 8px;text-align:left;color:var(--text);">Role</th>
                    <th style="padding:6px 8px;text-align:left;color:var(--text);">Email</th>
                    <th style="padding:6px 8px;text-align:left;color:var(--text);">Password</th>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:7px 8px;">Admin</td>
                    <td style="padding:7px 8px;">admin@careerconnect.com</td>
                    <td style="padding:7px 8px;font-weight:700;color:var(--primary);">admin123</td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:7px 8px;">Recruiter</td>
                    <td style="padding:7px 8px;">recruiter@careerconnect.com</td>
                    <td style="padding:7px 8px;font-weight:700;color:var(--primary);">recruiter123</td>
                </tr>
                <tr>
                    <td style="padding:7px 8px;">Student</td>
                    <td style="padding:7px 8px;">student@careerconnect.com</td>
                    <td style="padding:7px 8px;font-weight:700;color:var(--primary);">student123</td>
                </tr>
            </table>
        </div>

        <div class="alert alert-warning" style="margin-top:16px;text-align:left;">
            &#9888; <strong>Security:</strong> Delete or rename <code>setup.php</code> after first use.
        </div>

        <a href="index.php" class="btn btn-primary btn-lg" style="margin-top:20px;">Go to Career Connect &#10148;</a>
    </div>
</div>
</body>
</html>
