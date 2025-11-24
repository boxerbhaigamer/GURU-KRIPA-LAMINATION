<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    redirect(SITE_URL);
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    } else {
        $user = fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        
        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Delete old tokens for this email
            executeQuery("DELETE FROM password_reset_tokens WHERE email = ?", [$email]);
            
            // Insert new token
            executeQuery(
                "INSERT INTO password_reset_tokens (email, token, expires_at) VALUES (?, ?, ?)",
                [$email, $token, $expires]
            );
            
            // In production, send email here
            $reset_link = SITE_URL . "/auth/reset-password.php?token=" . $token;
            
            // For development, show the link
            $success = true;
            setFlashMessage("Password reset link has been sent to your email.", "success");
        } else {
            // Don't reveal if email exists or not
            $success = true;
            setFlashMessage("If the email exists, a reset link has been sent.", "success");
        }
    }
}

$page_title = "Forgot Password - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-key text-primary"></i> Forgot Password
                    </h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <p class="mb-0">Password reset instructions have been sent to your email.</p>
                        </div>
                    <?php endif; ?>
                    
                    <p class="text-muted text-center mb-4">
                        Enter your email address and we'll send you a link to reset your password.
                    </p>
                    
                    <form method="POST" action="">
                        <div class="form-outline mb-4">
                            <input type="email" id="email" name="email" class="form-control" required />
                            <label class="form-label" for="email">Email Address</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block mb-4">
                            <i class="fas fa-paper-plane"></i> Send Reset Link
                        </button>
                        
                        <div class="text-center">
                            <a href="login.php">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
