<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone_brand = strtoupper(sanitizeInput($_POST['phone_brand']));
    $phone_model = strtoupper(sanitizeInput($_POST['phone_model']));
    $issue_description = sanitizeInput($_POST['issue_description']);
    
    if (empty($phone_brand)) $errors[] = "Phone brand is required";
    if (empty($phone_model)) $errors[] = "Phone model is required";
    if (empty($issue_description)) $errors[] = "Issue description is required";
    
    if (empty($errors)) {
        $request_number = generateRepairNumber();
        
        $stmt = executeQuery(
            "INSERT INTO repair_requests (user_id, request_number, phone_brand, phone_model, issue_description) VALUES (?, ?, ?, ?, ?)",
            [$_SESSION['user_id'], $request_number, $phone_brand, $phone_model, $issue_description]
        );
        
        if ($stmt) {
            setFlashMessage("Repair request submitted successfully! Request #" . $request_number, "success");
            redirect(SITE_URL . '/account/repairs.php');
        } else {
            $errors[] = "Failed to submit repair request. Please try again.";
        }
    }
}

$page_title = "Book a Repair - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h2 class="mb-4"><i class="fas fa-tools"></i> Book a Repair</h2>
            
            <!-- Process Overview -->
            <div class="card mb-4 bg-light">
                <div class="card-body">
                    <h5 class="card-title">How It Works</h5>
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <i class="fas fa-clipboard-list fa-3x text-primary mb-2"></i>
                            <h6>1. Submit Request</h6>
                            <p class="small">Fill out the repair form</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <i class="fas fa-shipping-fast fa-3x text-primary mb-2"></i>
                            <h6>2. Ship to Us</h6>
                            <p class="small">Mail your device</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <i class="fas fa-wrench fa-3x text-primary mb-2"></i>
                            <h6>3. We Repair</h6>
                            <p class="small">Expert technicians fix it</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <i class="fas fa-box fa-3x text-primary mb-2"></i>
                            <h6>4. Ship Back</h6>
                            <p class="small">Receive your repaired device</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Repair Request Form</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-outline mb-4">
                                    <input type="text" name="phone_brand" class="form-control" value="<?php echo $_POST['phone_brand'] ?? ''; ?>" required />
                                    <label class="form-label">Phone Brand</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline mb-4">
                                    <input type="text" name="phone_model" class="form-control" value="<?php echo $_POST['phone_model'] ?? ''; ?>" required />
                                    <label class="form-label">Phone Model</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <textarea name="issue_description" class="form-control" rows="6" required><?php echo $_POST['issue_description'] ?? ''; ?></textarea>
                            <label class="form-label">Describe the Issue</label>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> <strong>Note:</strong> After submitting this request, our team will review it and contact you with a repair estimate and shipping instructions.
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Submit Repair Request
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Common Repairs -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Common Repairs</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-mobile-screen-button text-primary"></i> Screen Replacement</h6>
                            <p class="small text-muted">Cracked or damaged screen repair</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-battery-half text-primary"></i> Battery Replacement</h6>
                            <p class="small text-muted">Poor battery life or charging issues</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-charging-station text-primary"></i> Charging Port Repair</h6>
                            <p class="small text-muted">Not charging or loose connection</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-camera text-primary"></i> Camera Repair</h6>
                            <p class="small text-muted">Camera not working or blurry</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-volume-up text-primary"></i> Speaker/Microphone</h6>
                            <p class="small text-muted">Audio issues or no sound</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-droplet text-primary"></i> Water Damage</h6>
                            <p class="small text-muted">Liquid damage repair</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
