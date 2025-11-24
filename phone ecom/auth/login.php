<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    redirect(SITE_URL);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $errors[] = "Email and password are required";
    } else {
        $user = fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            setFlashMessage("Welcome back, " . $user['name'] . "!", "success");
            
            if ($user['is_admin'] == 1) {
                redirect(SITE_URL . '/admin/');
            } else {
                redirect($_GET['redirect'] ?? SITE_URL);
            }
        } else {
            $errors[] = "Invalid email or password";
        }
    }
}

$page_title = "Login - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt text-primary"></i> Login
                    </h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-outline mb-4">
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo $_POST['email'] ?? ''; ?>" required />
                            <label class="form-label" for="email">Email Address</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <input type="password" id="password" name="password" class="form-control" required />
                            <label class="form-label" for="password">Password</label>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col d-flex justify-content-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" />
                                    <label class="form-check-label" for="remember"> Remember me </label>
                                </div>
                            </div>
                            
                            <div class="col text-end">
                                <a href="forgot-password.php">Forgot password?</a>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block mb-4">
                            <i class="fas fa-sign-in-alt"></i> Sign in
                        </button>
                        
                        <div class="text-center">
                            <p>Not a member? <a href="register.php">Register</a></p>
                        </div>
                        
                        <div class="divider d-flex align-items-center my-4">
                            <p class="text-center fw-bold mx-3 mb-0">OR</p>
                        </div>
                        
                        <a class="btn btn-outline-danger btn-block" href="#" role="button">
                            <i class="fab fa-google me-2"></i> Sign in with Google
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
