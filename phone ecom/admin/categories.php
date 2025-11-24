<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle add/edit category
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'] ?? 0;
    $name = strtoupper(sanitizeInput($_POST['name']));
    $slug = generateSlug($_POST['slug'] ?: $name);
    $description = sanitizeInput($_POST['description']);
    $icon = sanitizeInput($_POST['icon'] ?? 'fa-mobile-alt');
    
    if ($category_id) {
        executeQuery(
            "UPDATE categories SET name=?, slug=?, description=?, icon=? WHERE id=?",
            [$name, $slug, $description, $icon, $category_id]
        );
        setFlashMessage("Category updated successfully", "success");
    } else {
        executeQuery(
            "INSERT INTO categories (name, slug, description, icon) VALUES (?, ?, ?, ?)",
            [$name, $slug, $description, $icon]
        );
        setFlashMessage("Category added successfully", "success");
    }
    redirect(SITE_URL . '/admin/categories.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    executeQuery("DELETE FROM categories WHERE id = ?", [$id]);
    setFlashMessage("Category deleted successfully", "success");
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = fetchAll("
    SELECT c.*, 
           (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count
    FROM categories c
    ORDER BY c.name ASC
");

$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_category = fetchOne("SELECT * FROM categories WHERE id = ?", [intval($_GET['edit'])]);
}

$page_title = "Manage Categories - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-tags"></i> Categories</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Products</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo $category['id']; ?></td>
                                        <td><i class="fas <?php echo $category['icon'] ?? 'fa-mobile-alt'; ?> fa-2x text-primary"></i></td>
                                        <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                        <td><code><?php echo $category['slug']; ?></code></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $category['product_count']; ?> products</span>
                                        </td>
                                        <td>
                                            <a href="?edit=<?php echo $category['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($category['product_count'] == 0): ?>
                                                <a href="?delete=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this category?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary" disabled title="Cannot delete category with products">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?php echo $edit_category ? 'Edit' : 'Add'; ?> Category</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <?php if ($edit_category): ?>
                            <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $edit_category['name'] ?? ''; ?>" required />
                            <label class="form-label">Category Name</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="slug" class="form-control" 
                                   value="<?php echo $edit_category['slug'] ?? ''; ?>" />
                            <label class="form-label">Slug (auto-generated if empty)</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <textarea name="description" class="form-control" rows="3"><?php echo $edit_category['description'] ?? ''; ?></textarea>
                            <label class="form-label">Description</label>
                        </div>
                        
                        <div class="form-outline mb-3">
                            <input type="text" name="icon" class="form-control" 
                                   value="<?php echo $edit_category['icon'] ?? 'fa-mobile-alt'; ?>" 
                                   placeholder="e.g., fa-mobile-alt, fa-battery-full, fa-shield-alt" />
                            <label class="form-label">Icon (FontAwesome class)</label>
                            <small class="text-muted d-block mt-1">
                                Common icons: fa-mobile-alt (Phone), fa-battery-full (Charger), fa-shield-alt (Case), 
                                fa-headphones (Audio), fa-film (Screen Protector), fa-memory (Memory Card)
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save"></i> <?php echo $edit_category ? 'Update' : 'Add'; ?> Category
                        </button>
                        
                        <?php if ($edit_category): ?>
                            <a href="categories.php" class="btn btn-outline-secondary w-100">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
