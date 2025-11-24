<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_repair'])) {
    $repair_id = intval($_POST['repair_id']);
    $status = $_POST['repair_status'];
    $admin_notes = sanitizeInput($_POST['admin_notes']);
    $estimated_cost = !empty($_POST['estimated_cost']) ? floatval($_POST['estimated_cost']) : null;
    
    executeQuery(
        "UPDATE repair_requests SET repair_status = ?, admin_notes = ?, estimated_cost = ? WHERE id = ?",
        [$status, $admin_notes, $estimated_cost, $repair_id]
    );
    
    executeQuery(
        "INSERT INTO repair_status_history (repair_id, status, notes) VALUES (?, ?, ?)",
        [$repair_id, $status, $admin_notes]
    );
    
    setFlashMessage("Repair status updated successfully", "success");
    redirect(SITE_URL . '/admin/repairs.php');
}

$repairs = fetchAll("
    SELECT rr.*, u.name as user_name, u.email as user_email
    FROM repair_requests rr
    JOIN users u ON rr.user_id = u.id
    ORDER BY rr.created_at DESC
");

$page_title = "Manage Repairs - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-tools"></i> Repair Requests</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Request #</th>
                            <th>Customer</th>
                            <th>Phone Model</th>
                            <th>Issue</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($repairs as $repair): ?>
                            <tr>
                                <td><strong><?php echo $repair['request_number']; ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($repair['user_name']); ?><br>
                                    <small class="text-muted"><?php echo $repair['user_email']; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($repair['phone_brand'] . ' ' . $repair['phone_model']); ?></td>
                                <td><?php echo htmlspecialchars(substr($repair['issue_description'], 0, 50)) . '...'; ?></td>
                                <td>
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
                                </td>
                                <td>
                                    <?php if ($repair['estimated_cost']): ?>
                                        <?php echo formatPrice($repair['estimated_cost']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($repair['created_at'])); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-mdb-toggle="modal" data-mdb-target="#repairModal<?php echo $repair['id']; ?>">
                                        <i class="fas fa-edit"></i> Update
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Modal for each repair -->
                            <div class="modal fade" id="repairModal<?php echo $repair['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Repair: <?php echo $repair['request_number']; ?></h5>
                                            <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="repair_id" value="<?php echo $repair['id']; ?>">
                                                
                                                <div class="mb-3">
                                                    <strong>Customer:</strong> <?php echo htmlspecialchars($repair['user_name']); ?><br>
                                                    <strong>Phone:</strong> <?php echo htmlspecialchars($repair['phone_brand'] . ' ' . $repair['phone_model']); ?><br>
                                                    <strong>Issue:</strong> <?php echo nl2br(htmlspecialchars($repair['issue_description'])); ?>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Repair Status</label>
                                                    <select name="repair_status" class="form-select" required>
                                                        <option value="awaiting_device" <?php echo $repair['repair_status'] == 'awaiting_device' ? 'selected' : ''; ?>>Awaiting Device</option>
                                                        <option value="in_repair" <?php echo $repair['repair_status'] == 'in_repair' ? 'selected' : ''; ?>>In Repair</option>
                                                        <option value="awaiting_payment" <?php echo $repair['repair_status'] == 'awaiting_payment' ? 'selected' : ''; ?>>Awaiting Payment</option>
                                                        <option value="shipped_back" <?php echo $repair['repair_status'] == 'shipped_back' ? 'selected' : ''; ?>>Shipped Back</option>
                                                        <option value="completed" <?php echo $repair['repair_status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Estimated Cost (₹)</label>
                                                    <input type="number" name="estimated_cost" class="form-control" step="0.01" value="<?php echo $repair['estimated_cost']; ?>">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Admin Notes</label>
                                                    <textarea name="admin_notes" class="form-control" rows="4"><?php echo htmlspecialchars($repair['admin_notes']); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Close</button>
                                                <button type="submit" name="update_repair" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Update Repair
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
