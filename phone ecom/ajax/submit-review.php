<?php
require_once __DIR__ . '/../config/config.php';

if (!isLoggedIn()) {
    setFlashMessage("Please login to submit a review", "error");
    redirect(SITE_URL . '/auth/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $review_text = sanitizeInput($_POST['review_text']);
    
    if ($product_id && $rating >= 1 && $rating <= 5) {
        // Check if user already reviewed this product
        $existing = fetchOne(
            "SELECT id FROM product_reviews WHERE product_id = ? AND user_id = ?",
            [$product_id, $_SESSION['user_id']]
        );
        
        if ($existing) {
            executeQuery(
                "UPDATE product_reviews SET rating = ?, review_text = ? WHERE id = ?",
                [$rating, $review_text, $existing['id']]
            );
            setFlashMessage("Review updated successfully", "success");
        } else {
            executeQuery(
                "INSERT INTO product_reviews (product_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)",
                [$product_id, $_SESSION['user_id'], $rating, $review_text]
            );
            setFlashMessage("Review submitted successfully", "success");
        }
    }
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
