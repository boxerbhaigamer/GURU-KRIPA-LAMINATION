<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    echo json_encode(['suggestions' => []]);
    exit;
}

// Prepare search term for LIKE query (convert to uppercase for case-insensitive search)
$query_upper = strtoupper($query);
$search_term = '%' . $query_upper . '%';

// Get product suggestions with fuzzy matching
$suggestions = fetchAll("
    SELECT DISTINCT
        p.id,
        p.name,
        p.slug,
        p.price,
        pi.image_path,
        c.name as category_name,
        CASE 
            WHEN p.name LIKE ? THEN 1
            WHEN p.name LIKE ? THEN 2
            WHEN p.description LIKE ? THEN 3
            WHEN c.name LIKE ? THEN 4
            ELSE 5
        END as relevance
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE 
        p.name LIKE ? OR 
        p.description LIKE ? OR 
        c.name LIKE ?
    ORDER BY relevance ASC, p.name ASC
    LIMIT 8
", [
    $query_upper . '%',           // Starts with query (highest priority)
    '%' . $query_upper . '%',     // Contains query
    '%' . $query_upper . '%',     // Description contains
    '%' . $query_upper . '%',     // Category contains
    '%' . $query_upper . '%',     // Main search - name
    '%' . $query_upper . '%',     // Main search - description
    '%' . $query_upper . '%'      // Main search - category
]);

// Get popular search terms (categories and common keywords)
$popular_searches = fetchAll("
    SELECT DISTINCT name as term, 'category' as type
    FROM categories
    WHERE name LIKE ?
    LIMIT 3
", ['%' . $query_upper . '%']);

// Format suggestions
$formatted_suggestions = [];
foreach ($suggestions as $product) {
    $formatted_suggestions[] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'slug' => $product['slug'],
        'price' => formatPrice($product['price']),
        'image' => !empty($product['image_path']) 
            ? PRODUCT_IMAGE_URL . '/' . $product['image_path'] 
            : SITE_URL . '/assets/images/no-image.png',
        'category' => $product['category_name'],
        'url' => SITE_URL . '/product-detail.php?slug=' . $product['slug'],
        'type' => 'product'
    ];
}

// Add popular searches
foreach ($popular_searches as $search) {
    $formatted_suggestions[] = [
        'term' => $search['term'],
        'type' => $search['type'],
        'url' => SITE_URL . '/search.php?q=' . urlencode($search['term'])
    ];
}

echo json_encode([
    'query' => $query,
    'suggestions' => $formatted_suggestions
]);
