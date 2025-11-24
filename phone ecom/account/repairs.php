<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$repairs = fetchAll("
    SELECT * FROM repair_requests 
    WHERE user_id = ? 
    ORDER BY created_at DESC
", [$_SESSION['user_id']]);

$page_title = "My Repairs - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-wrench"></i> My Repairs</h2>
        <a href="<?php echo SITE_URL; ?>/book-repair.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Book New Repair
        </a>
    </div>
    
    <?php if (empty($repairs)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> You haven't booked any repairs yet.
            <a href="<?php echo SITE_URL; ?>/book-repair.php" class="alert-link">Book a repair now!</a>
        </div>
    <?php else: ?>
        <?php foreach ($repairs as $repair): ?>
            <?php
            $status_history = fetchAll("
                SELECT * FROM repair_status_history 
                WHERE repair_id = ? 
                ORDER BY created_at DESC
            ", [$repair['id']]);
            ?>
            
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <strong>Request #<?php echo $repair['request_number']; ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Submitted on <?php echo date('M d, Y', strtotime($repair['created_at'])); ?></small>
                        </div>
                        <div class="col-md-4 text-end">
                            <?php
                            $badge_class = match($repair['repair_status']) {
                                'awaiting_device' => 'warning',
                                'in_repair' => 'info',
                                'awaiting_payment' => 'primary',
                                'shipped_back' => 'success',
                                'completed' => 'success',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?php echo $badge_class; ?>">
                                <?php echo ucwords(str_replace('_', ' ', $repair['repair_status'])); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($repair['phone_brand'] . ' ' . $repair['phone_model']); ?></p>
                            <p><strong>Issue:</strong><br><?php echo nl2br(htmlspecialchars($repair['issue_description'])); ?></p>
                            <?php if ($repair['estimated_cost']): ?>
                                <p><strong>Estimated Cost:</strong> <?php echo formatPrice($repair['estimated_cost']); ?></p>
                            <?php endif; ?>
                            <?php if ($repair['admin_notes']): ?>
                                <div class="alert alert-info">
                                    <strong>Admin Notes:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($repair['admin_notes'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6>Status History</h6>
                            <?php if (!empty($status_history)): ?>
                                <div class="timeline">
                                    <?php foreach ($status_history as $history): ?>
                                        <div class="mb-3">
                                            <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($history['created_at'])); ?></small><br>
                                            <strong><?php echo ucwords(str_replace('_', ' ', $history['status'])); ?></strong>
                                            <?php if ($history['notes']): ?>
                                                <br><small><?php echo htmlspecialchars($history['notes']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No status updates yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
