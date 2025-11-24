<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    redirect(SITE_URL);
}

$errors = [];
$token_valid = false;
$token = $_GET['token'] ?? '';

// Verify token
if (!empty($token)) {
    $token_data = fetchOne(
        "SELECT * FROM password_reset_tokens WHERE token = ? AND expires_at > NOW()",
        [$token]
    );
    
    if ($token_data) {
        $token_valid = true;
    } else {
        $errors[] = "Invalid or expired reset link";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $token_valid) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        executeQuery(
            "UPDATE users SET password = ? WHERE email = ?",
            [$hashed_password, $token_data['email']]
        );
        
        executeQuery("DELETE FROM password_reset_tokens WHERE token = ?", [$token]);
        
        setFlashMessage("Password reset successful! Please login.", "success");
        redirect(SITE_URL . '/auth/login.php');
    }
}

$page_title = "Reset Password - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-lock text-primary"></i> Reset Password
                    </h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($token_valid): ?>
                        <form method="POST" action="">
                            <div class="form-outline mb-4">
                                <input type="password" id="password" name="password" class="form-control" required />
                                <label class="form-label" for="password">New Password</label>
                            </div>
                            
                            <div class="form-outline mb-4">
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
                                <label class="form-label" for="confirm_password">Confirm Password</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block mb-4">
                                <i class="fas fa-check"></i> Reset Password
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <p class="mb-0">Invalid or expired reset link. Please request a new one.</p>
                        </div>
                        <a href="forgot-password.php" class="btn btn-primary btn-block">
                            Request New Link
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
