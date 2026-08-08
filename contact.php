<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Name, email, and message are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = 'Your message has been sent! We will respond within 24–48 hours.';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
        $stmt->close();
    }
}

$pageTitle = 'Contact Us';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero">
    <h1>Contact Us</h1>
    <p>Have questions? We'd love to hear from you.</p>
</div>

<div class="section">
    <div class="container">
        <div class="grid-2" style="gap:40px;align-items:start;">
            <!-- Contact Form -->
            <div class="card">
                <h3 style="margin-bottom:20px;">&#9993; Send Us a Message</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="contact.php" data-validate>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Full name" data-required
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                placeholder="you@example.com" data-required
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control"
                            placeholder="What is this about?"
                            value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="6"
                            placeholder="Write your message here..." data-required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message &#10148;</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div>
                <div class="card" style="margin-bottom:20px;">
                    <h3 style="margin-bottom:20px;">&#128205; Get in Touch</h3>
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="font-size:1.5rem;">&#128205;</div>
                            <div>
                                <strong>Office Address</strong>
                                <p style="margin:0;">Career Connect HQ<br>Guntur, India - 522213</p>
                            </div>
                        </div>
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="font-size:1.5rem;">&#128231;</div>
                            <div>
                                <strong>Email</strong>
                                <p style="margin:0;">info@careerconnect.com<br>support@careerconnect.com</p>
                            </div>
                        </div>
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="font-size:1.5rem;">&#128222;</div>
                            <div>
                                <strong>Phone</strong>
                                <p style="margin:0;">+91 79933 28366<br>Mon–Fri, 9 AM – 6 PM IST</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h4 style="margin-bottom:12px;">&#9889; Quick Responses</h4>
                    <p style="margin:0;">We typically respond to all inquiries within <strong>24–48 hours</strong> on business days.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
