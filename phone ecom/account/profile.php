<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$errors = [];
$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    
    // Check if email is already taken by another user
    $existing = fetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $_SESSION['user_id']]);
    if ($existing) $errors[] = "Email already in use";
    
    // Password change validation
    if (!empty($new_password)) {
        if (!password_verify($current_password, $user['password'])) {
            $errors[] = "Current password is incorrect";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "Passwords do not match";
        }
    }
    
    if (empty($errors)) {
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            executeQuery(
                "UPDATE users SET name=?, email=?, phone=?, password=? WHERE id=?",
                [$name, $email, $phone, $hashed_password, $_SESSION['user_id']]
            );
            setFlashMessage("Profile and password updated successfully", "success");
        } else {
            executeQuery(
                "UPDATE users SET name=?, email=?, phone=? WHERE id=?",
                [$name, $email, $phone, $_SESSION['user_id']]
            );
            setFlashMessage("Profile updated successfully", "success");
        }
        
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        redirect(SITE_URL . '/account/profile.php');
    }
}

$page_title = "My Profile - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-user-edit"></i> My Profile</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-outline mb-4">
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required />
                            <label class="form-label">Full Name</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required />
                            <label class="form-label">Email Address</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" />
                            <label class="form-label">Phone Number</label>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="mb-3">Change Password (Optional)</h6>
                        
                        <div class="form-outline mb-4">
                            <input type="password" name="current_password" class="form-control" />
                            <label class="form-label">Current Password</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <input type="password" name="new_password" class="form-control" />
                            <label class="form-label">New Password</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <input type="password" name="confirm_password" class="form-control" />
                            <label class="form-label">Confirm New Password</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
