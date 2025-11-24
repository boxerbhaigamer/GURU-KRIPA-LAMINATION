<?php
require_once __DIR__ . '/config/config.php';

$page_key = $_GET['page'] ?? '';

if (empty($page_key)) {
    redirect(SITE_URL);
}

$page = fetchOne("SELECT * FROM static_pages WHERE page_key = ?", [$page_key]);

if (!$page) {
    redirect(SITE_URL);
}

$page_title = $page['title'] . " - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><?php echo htmlspecialchars($page['title']); ?></h2>
    
    <div class="card">
        <div class="card-body">
            <?php echo $page['content']; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
