<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

// Handle add/edit address
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address_id = $_POST['address_id'] ?? 0;
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $address_line1 = sanitizeInput($_POST['address_line1']);
    $address_line2 = sanitizeInput($_POST['address_line2']);
    $city = sanitizeInput($_POST['city']);
    $state = sanitizeInput($_POST['state']);
    $pincode = sanitizeInput($_POST['pincode']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    
    if ($is_default) {
        executeQuery("UPDATE addresses SET is_default = 0 WHERE user_id = ?", [$_SESSION['user_id']]);
    }
    
    if ($address_id) {
        executeQuery(
            "UPDATE addresses SET full_name=?, phone=?, address_line1=?, address_line2=?, city=?, state=?, pincode=?, is_default=? WHERE id=? AND user_id=?",
            [$full_name, $phone, $address_line1, $address_line2, $city, $state, $pincode, $is_default, $address_id, $_SESSION['user_id']]
        );
        setFlashMessage("Address updated successfully", "success");
    } else {
        executeQuery(
            "INSERT INTO addresses (user_id, full_name, phone, address_line1, address_line2, city, state, pincode, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$_SESSION['user_id'], $full_name, $phone, $address_line1, $address_line2, $city, $state, $pincode, $is_default]
        );
        setFlashMessage("Address added successfully", "success");
    }
    redirect(SITE_URL . '/account/addresses.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    executeQuery("DELETE FROM addresses WHERE id = ? AND user_id = ?", [$id, $_SESSION['user_id']]);
    setFlashMessage("Address deleted successfully", "success");
    redirect(SITE_URL . '/account/addresses.php');
}

$addresses = fetchAll("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC", [$_SESSION['user_id']]);
$edit_address = null;

if (isset($_GET['edit'])) {
    $edit_address = fetchOne("SELECT * FROM addresses WHERE id = ? AND user_id = ?", [intval($_GET['edit']), $_SESSION['user_id']]);
}

$page_title = "My Addresses - PhoneStore";
include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-map-marker-alt"></i> My Addresses</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <?php if (empty($addresses)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No saved addresses. Add your first address below.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($addresses as $address): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <?php if ($address['is_default']): ?>
                                        <span class="badge bg-success mb-2">Default</span>
                                    <?php endif; ?>
                                    <h6><?php echo htmlspecialchars($address['full_name']); ?></h6>
                                    <p class="mb-1"><?php echo htmlspecialchars($address['address_line1']); ?></p>
                                    <?php if ($address['address_line2']): ?>
                                        <p class="mb-1"><?php echo htmlspecialchars($address['address_line2']); ?></p>
                                    <?php endif; ?>
                                    <p class="mb-1"><?php echo htmlspecialchars($address['city'] . ', ' . $address['state'] . ' - ' . $address['pincode']); ?></p>
                                    <p class="mb-3">Phone: <?php echo htmlspecialchars($address['phone']); ?></p>
                                    
                                    <a href="?edit=<?php echo $address['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?delete=<?php echo $address['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this address?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?php echo $edit_address ? 'Edit' : 'Add'; ?> Address</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <?php if ($edit_address): ?>
                            <input type="hidden" name="address_id" value="<?php echo $edit_address['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="full_name" class="form-control" value="<?php echo $edit_address['full_name'] ?? ''; ?>" required />
                            <label class="form-label">Full Name</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="tel" name="phone" class="form-control" value="<?php echo $edit_address['phone'] ?? ''; ?>" required />
                            <label class="form-label">Phone Number</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="address_line1" class="form-control" value="<?php echo $edit_address['address_line1'] ?? ''; ?>" required />
                            <label class="form-label">Address Line 1</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="address_line2" class="form-control" value="<?php echo $edit_address['address_line2'] ?? ''; ?>" />
                            <label class="form-label">Address Line 2 (Optional)</label>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-outline mb-3">
                                    <input type="text" name="city" class="form-control" value="<?php echo $edit_address['city'] ?? ''; ?>" required />
                                    <label class="form-label">City</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline mb-3">
                                    <input type="text" name="state" class="form-control" value="<?php echo $edit_address['state'] ?? ''; ?>" required />
                                    <label class="form-label">State</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="pincode" class="form-control" value="<?php echo $edit_address['pincode'] ?? ''; ?>" required />
                            <label class="form-label">Pincode</label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_default" id="is_default" 
                                   <?php echo ($edit_address['is_default'] ?? 0) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_default">Set as default address</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> <?php echo $edit_address ? 'Update' : 'Add'; ?> Address
                        </button>
                        
                        <?php if ($edit_address): ?>
                            <a href="addresses.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
