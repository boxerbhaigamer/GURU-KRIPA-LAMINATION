<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

header('Content-Type: application/json');

$image_id = intval($_POST['image_id'] ?? 0);

if (!$image_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid image ID']);
    exit;
}

// Get image details
$image = fetchOne("SELECT * FROM product_images WHERE id = ?", [$image_id]);

if (!$image) {
    echo json_encode(['success' => false, 'message' => 'Image not found']);
    exit;
}

// Don't allow deleting the primary image if it's the only image
$image_count = fetchOne("SELECT COUNT(*) as count FROM product_images WHERE product_id = ?", [$image['product_id']])['count'];

if ($image['is_primary'] && $image_count > 1) {
    // Set another image as primary before deleting
    executeQuery("UPDATE product_images SET is_primary = 1 WHERE product_id = ? AND id != ? LIMIT 1", [$image['product_id'], $image_id]);
}

// Delete the file
$file_path = PRODUCT_IMAGE_PATH . '/' . $image['image_path'];
if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete from database
executeQuery("DELETE FROM product_images WHERE id = ?", [$image_id]);

echo json_encode(['success' => true, 'message' => 'Image deleted successfully']);
