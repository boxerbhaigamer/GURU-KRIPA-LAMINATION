<?php
/**
 * XML Sitemap Generator
 * Run this file to generate sitemap.xml
 */
require_once __DIR__ . '/config/config.php';

// Start XML
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Homepage
$xml .= "  <url>\n";
$xml .= "    <loc>" . SITE_URL . "/</loc>\n";
$xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
$xml .= "    <changefreq>daily</changefreq>\n";
$xml .= "    <priority>1.0</priority>\n";
$xml .= "  </url>\n";

// Static pages
$static_pages = [
    ['url' => '/products.php', 'priority' => '0.9', 'changefreq' => 'daily'],
    ['url' => '/accessories.php', 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['url' => '/spare-parts.php', 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['url' => '/book-repair.php', 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['url' => '/cart.php', 'priority' => '0.5', 'changefreq' => 'weekly'],
    ['url' => '/search.php', 'priority' => '0.6', 'changefreq' => 'weekly'],
];

foreach ($static_pages as $page) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . SITE_URL . $page['url'] . "</loc>\n";
    $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    $xml .= "    <changefreq>{$page['changefreq']}</changefreq>\n";
    $xml .= "    <priority>{$page['priority']}</priority>\n";
    $xml .= "  </url>\n";
}

// Dynamic pages
$dynamic_pages = [
    ['slug' => 'about_us', 'priority' => '0.6'],
    ['slug' => 'contact', 'priority' => '0.7'],
    ['slug' => 'faq', 'priority' => '0.6'],
    ['slug' => 'shipping_policy', 'priority' => '0.5'],
    ['slug' => 'terms_of_service', 'priority' => '0.5'],
];

foreach ($dynamic_pages as $page) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . SITE_URL . "/page.php?page={$page['slug']}</loc>\n";
    $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    $xml .= "    <changefreq>monthly</changefreq>\n";
    $xml .= "    <priority>{$page['priority']}</priority>\n";
    $xml .= "  </url>\n";
}

// Products
$products = fetchAll("
    SELECT slug, updated_at 
    FROM products 
    WHERE stock_quantity > 0 
    ORDER BY created_at DESC
");

foreach ($products as $product) {
    $lastmod = date('Y-m-d', strtotime($product['updated_at']));
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . SITE_URL . "/product-detail.php?slug=" . urlencode($product['slug']) . "</loc>\n";
    $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.8</priority>\n";
    $xml .= "  </url>\n";
}

// Categories
$categories = fetchAll("SELECT slug FROM categories ORDER BY name ASC");

foreach ($categories as $category) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . SITE_URL . "/products.php?category=" . urlencode($category['slug']) . "</loc>\n";
    $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.7</priority>\n";
    $xml .= "  </url>\n";
}

// Close XML
$xml .= "</urlset>";

// Save to file
$filename = __DIR__ . '/sitemap.xml';
if (file_put_contents($filename, $xml)) {
    echo "✓ Sitemap generated successfully!\n";
    echo "Location: {$filename}\n";
    echo "Total URLs: " . (count($products) + count($categories) + count($static_pages) + count($dynamic_pages) + 1) . "\n";
} else {
    echo "✗ Error generating sitemap\n";
}
