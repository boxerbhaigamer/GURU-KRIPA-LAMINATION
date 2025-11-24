<?php
require_once __DIR__ . '/config/config.php';

echo "<h2>Phone Models Test</h2>";

// Get all phone models
$phone_models = fetchAll("SELECT * FROM phone_models ORDER BY brand, model_name ASC");

echo "<h3>Total Models: " . count($phone_models) . "</h3>";

if (empty($phone_models)) {
    echo "<p style='color: red;'>No phone models found in database!</p>";
    echo "<p>You need to add some models first. Go to Add Product page and click 'ADD MODEL' button.</p>";
} else {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Brand</th><th>Model Name</th><th>Slug</th></tr>";
    foreach ($phone_models as $model) {
        echo "<tr>";
        echo "<td>" . $model['id'] . "</td>";
        echo "<td>" . htmlspecialchars($model['brand']) . "</td>";
        echo "<td>" . htmlspecialchars($model['model_name']) . "</td>";
        echo "<td>" . htmlspecialchars($model['slug']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<h3>JSON Output (for debugging):</h3>";
echo "<pre>" . json_encode($phone_models, JSON_PRETTY_PRINT) . "</pre>";
?>
