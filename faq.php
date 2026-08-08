<?php
require_once 'config/database.php';
require_once 'config/connection.php';
require_once 'includes/session.php';

$conn = getConnection();
$result = $conn->query('SELECT question, answer FROM faq ORDER BY sort_order ASC');
$faqs = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'FAQ';
$cssPath   = '';
$rootPath  = '';
require_once 'includes/header.php';
?>

<main>
<div class="page-hero">
    <h1>Frequently Asked Questions</h1>
    <p>Find answers to common questions about Career Connect</p>
</div>

<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>Got Questions? We Have Answers.</h2>
            <p>Browse through our FAQ or <a href="contact.php">contact us</a> if you need more help.</p>
            <div class="title-underline"></div>
        </div>

        <?php if (empty($faqs)): ?>
            <div class="empty-state">
                <div class="empty-icon">&#10067;</div>
                <h3>No FAQs available yet.</h3>
                <p>Check back later or <a href="contact.php">contact us</a> directly.</p>
            </div>
        <?php else: ?>
        <div class="faq-list">
            <?php foreach ($faqs as $i => $faq): ?>
            <div class="faq-item">
                <button class="faq-question <?php echo $i === 0 ? 'active' : ''; ?>" type="button">
                    <span><?php echo htmlspecialchars($faq['question']); ?></span>
                    <span class="faq-icon">&#9660;</span>
                </button>
                <div class="faq-answer <?php echo $i === 0 ? 'open' : ''; ?>">
                    <?php echo htmlspecialchars($faq['answer']); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="card text-center" style="max-width:500px;margin:40px auto 0;">
            <h3 style="margin-bottom:10px;">Still have questions?</h3>
            <p>Our support team is happy to help you out.</p>
            <a href="contact.php" class="btn btn-primary">Contact Support</a>
        </div>
    </div>
</div>
</main>

<?php require_once 'includes/footer.php'; ?>
