<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle add/edit banner
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $banner_id = $_POST['banner_id'] ?? 0;
    $title = sanitizeInput($_POST['title']);
    $link_url = sanitizeInput($_POST['link_url']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $display_order = intval($_POST['display_order']);
    
    if ($banner_id) {
        // Update existing banner
        $image_path = $_POST['existing_image'];
        
        // Handle new image upload
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = BANNER_IMAGE_PATH;
            $file_name = time() . '_' . $_FILES['image']['name'];
            $file_path = $upload_dir . '/' . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                // Delete old image
                if (file_exists($upload_dir . '/' . $image_path)) {
                    unlink($upload_dir . '/' . $image_path);
                }
                $image_path = $file_name;
            }
        }
        
        executeQuery(
            "UPDATE banners SET title=?, image_path=?, link_url=?, is_active=?, display_order=? WHERE id=?",
            [$title, $image_path, $link_url, $is_active, $display_order, $banner_id]
        );
        setFlashMessage("Banner updated successfully", "success");
    } else {
        // Add new banner
        if (empty($_FILES['image']['name'])) {
            setFlashMessage("Please select an image", "error");
            redirect(SITE_URL . '/admin/banners.php');
        }
        
        $upload_dir = BANNER_IMAGE_PATH;
        $file_name = time() . '_' . $_FILES['image']['name'];
        $file_path = $upload_dir . '/' . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
            executeQuery(
                "INSERT INTO banners (title, image_path, link_url, is_active, display_order) VALUES (?, ?, ?, ?, ?)",
                [$title, $file_name, $link_url, $is_active, $display_order]
            );
            setFlashMessage("Banner added successfully", "success");
        } else {
            setFlashMessage("Failed to upload image", "error");
        }
    }
    redirect(SITE_URL . '/admin/banners.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $banner = fetchOne("SELECT * FROM banners WHERE id = ?", [$id]);
    
    if ($banner) {
        // Delete image file
        $image_path = BANNER_IMAGE_PATH . '/' . $banner['image_path'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        
        executeQuery("DELETE FROM banners WHERE id = ?", [$id]);
        setFlashMessage("Banner deleted successfully", "success");
    }
    redirect(SITE_URL . '/admin/banners.php');
}

$banners = fetchAll("SELECT * FROM banners ORDER BY display_order ASC, created_at DESC");

$edit_banner = null;
if (isset($_GET['edit'])) {
    $edit_banner = fetchOne("SELECT * FROM banners WHERE id = ?", [intval($_GET['edit'])]);
}

$page_title = "Manage Banners - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-images"></i> Homepage Banners</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <?php if (empty($banners)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No banners created yet. Add your first banner!
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($banners as $banner): ?>
                                <div class="col-md-6 mb-4">
                                    <div class="card">
                                        <img src="<?php echo BANNER_IMAGE_URL . '/' . $banner['image_path']; ?>" 
                                             class="card-img-top" alt="<?php echo htmlspecialchars($banner['title']); ?>"
                                             style="height: 200px; object-fit: cover;">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($banner['title']); ?></h6>
                                            <p class="card-text small">
                                                <strong>Order:</strong> <?php echo $banner['display_order']; ?><br>
                                                <strong>Status:</strong> 
                                                <span class="badge bg-<?php echo $banner['is_active'] ? 'success' : 'secondary'; ?>">
                                                    <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
                                                </span>
                                            </p>
                                            <?php if ($banner['link_url']): ?>
                                                <p class="card-text small">
                                                    <strong>Link:</strong> <a href="<?php echo $banner['link_url']; ?>" target="_blank">View</a>
                                                </p>
                                            <?php endif; ?>
                                            <div class="btn-group w-100">
                                                <a href="?edit=<?php echo $banner['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="?delete=<?php echo $banner['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this banner?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?php echo $edit_banner ? 'Edit' : 'Add'; ?> Banner</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <?php if ($edit_banner): ?>
                            <input type="hidden" name="banner_id" value="<?php echo $edit_banner['id']; ?>">
                            <input type="hidden" name="existing_image" value="<?php echo $edit_banner['image_path']; ?>">
                            
                            <div class="mb-3">
                                <img src="<?php echo BANNER_IMAGE_URL . '/' . $edit_banner['image_path']; ?>" 
                                     class="img-fluid" alt="Current banner">
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Banner Image <?php echo $edit_banner ? '(Upload new to replace)' : ''; ?></label>
                            <input type="file" name="image" class="form-control" accept="image/*" <?php echo $edit_banner ? '' : 'required'; ?> />
                            <small class="text-muted">Recommended: 1920x600px</small>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="title" class="form-control" 
                                   value="<?php echo $edit_banner['title'] ?? ''; ?>" />
                            <label class="form-label">Banner Title (Optional)</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="url" name="link_url" class="form-control" 
                                   value="<?php echo $edit_banner['link_url'] ?? ''; ?>" />
                            <label class="form-label">Link URL (Optional)</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="number" name="display_order" class="form-control" 
                                   value="<?php echo $edit_banner['display_order'] ?? 0; ?>" />
                            <label class="form-label">Display Order</label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                   <?php echo ($edit_banner['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save"></i> <?php echo $edit_banner ? 'Update' : 'Add'; ?> Banner
                        </button>
                        
                        <?php if ($edit_banner): ?>
                            <a href="banners.php" class="btn btn-outline-secondary w-100">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
