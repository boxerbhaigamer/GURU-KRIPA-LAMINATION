<?php
// Test file to verify admin setup
require_once __DIR__ . '/config/config.php';

echo "<h2>Admin Setup Test</h2>";

// Test database connection
echo "<h3>1. Database Connection</h3>";
try {
    $conn = getDBConnection();
    echo "✅ Database connected successfully<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Check if admin user exists
echo "<h3>2. Admin User Check</h3>";
$admin = fetchOne("SELECT * FROM users WHERE email = 'admin@phonestore.com'");
if ($admin) {
    echo "✅ Admin user exists<br>";
    echo "Name: " . htmlspecialchars($admin['name']) . "<br>";
    echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
    echo "Is Admin: " . ($admin['is_admin'] ? 'Yes' : 'No') . "<br>";
} else {
    echo "❌ Admin user not found<br>";
}

// Test password
echo "<h3>3. Password Test</h3>";
$test_password = 'admin123';
if ($admin && password_verify($test_password, $admin['password'])) {
    echo "✅ Password 'admin123' is correct<br>";
} else {
    echo "❌ Password verification failed<br>";
}

// Check session
echo "<h3>4. Session Status</h3>";
if (isLoggedIn()) {
    echo "✅ You are logged in as: " . $_SESSION['user_name'] . "<br>";
    if (isAdmin()) {
        echo "✅ You have admin privileges<br>";
        echo '<a href="' . SITE_URL . '/admin">Go to Admin Panel</a><br>';
    } else {
        echo "❌ You don't have admin privileges<br>";
    }
} else {
    echo "❌ You are not logged in<br>";
    echo '<a href="' . SITE_URL . '/auth/login.php">Login Here</a><br>';
}

echo "<hr>";
echo "<h3>Quick Links</h3>";
echo '<a href="' . SITE_URL . '">Home</a> | ';
echo '<a href="' . SITE_URL . '/auth/login.php">Login</a> | ';
echo '<a href="' . SITE_URL . '/admin">Admin Panel</a>';
?>
