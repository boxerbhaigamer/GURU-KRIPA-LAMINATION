<?php
// Admin Setup Script - Run this once to create/reset admin account
require_once __DIR__ . '/config/config.php';

echo "<h2>Admin Account Setup</h2>";

// Admin credentials
$admin_email = 'admin@phonestore.com';
$admin_password = 'admin123';
$admin_name = 'Admin';

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

echo "<h3>Step 1: Check if admin exists</h3>";
$existing_admin = fetchOne("SELECT * FROM users WHERE email = ?", [$admin_email]);

if ($existing_admin) {
    echo "✅ Admin user found. Updating password...<br>";
    
    // Update existing admin
    $stmt = executeQuery(
        "UPDATE users SET password = ?, name = ?, is_admin = 1 WHERE email = ?",
        [$hashed_password, $admin_name, $admin_email]
    );
    
    if ($stmt) {
        echo "✅ Admin password updated successfully!<br>";
    } else {
        echo "❌ Failed to update admin password<br>";
    }
} else {
    echo "⚠️ Admin user not found. Creating new admin...<br>";
    
    // Create new admin
    $stmt = executeQuery(
        "INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 1)",
        [$admin_name, $admin_email, $hashed_password]
    );
    
    if ($stmt) {
        echo "✅ Admin account created successfully!<br>";
    } else {
        echo "❌ Failed to create admin account<br>";
    }
}

echo "<hr>";
echo "<h3>Admin Login Credentials:</h3>";
echo "<strong>Email:</strong> admin@phonestore.com<br>";
echo "<strong>Password:</strong> admin123<br>";
echo "<hr>";

// Verify the password works
echo "<h3>Step 2: Verify Password</h3>";
$verify_admin = fetchOne("SELECT * FROM users WHERE email = ?", [$admin_email]);

if ($verify_admin && password_verify($admin_password, $verify_admin['password'])) {
    echo "✅ Password verification successful!<br>";
    echo "✅ Admin account is ready to use!<br>";
} else {
    echo "❌ Password verification failed<br>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo '<ol>';
echo '<li><a href="' . SITE_URL . '/auth/login.php" target="_blank">Go to Login Page</a></li>';
echo '<li>Use the credentials above to login</li>';
echo '<li>You will be redirected to the admin panel</li>';
echo '</ol>';

echo "<hr>";
echo "<p><strong>⚠️ Security Note:</strong> Delete this file after setup!</p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2 {
    color: #1266f1;
}
h3 {
    color: #333;
    margin-top: 20px;
}
a {
    color: #1266f1;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
