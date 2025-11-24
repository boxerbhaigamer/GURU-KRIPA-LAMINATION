<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle update page
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $page_id = intval($_POST['page_id']);
    $title = sanitizeInput($_POST['title']);
    $content = $_POST['content']; // Don't sanitize HTML content
    
    executeQuery(
        "UPDATE static_pages SET title=?, content=? WHERE id=?",
        [$title, $content, $page_id]
    );
    
    setFlashMessage("Page updated successfully", "success");
    redirect(SITE_URL . '/admin/pages.php');
}

$pages = fetchAll("SELECT * FROM static_pages ORDER BY title ASC");

$edit_page = null;
if (isset($_GET['edit'])) {
    $edit_page = fetchOne("SELECT * FROM static_pages WHERE id = ?", [intval($_GET['edit'])]);
}

$page_title = "Manage Pages - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-file-alt"></i> Static Pages</h2>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Pages</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($pages as $page): ?>
                        <a href="?edit=<?php echo $page['id']; ?>" 
                           class="list-group-item list-group-item-action <?php echo $edit_page && $edit_page['id'] == $page['id'] ? 'active' : ''; ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo htmlspecialchars($page['title']); ?></strong><br>
                                    <small class="<?php echo $edit_page && $edit_page['id'] == $page['id'] ? 'text-white-50' : 'text-muted'; ?>">
                                        <?php echo $page['page_key']; ?>
                                    </small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h6>Page URLs</h6>
                    <p class="small text-muted">Pages are accessible at:</p>
                    <code><?php echo SITE_URL; ?>/page.php?page=PAGE_KEY</code>
                    <hr>
                    <p class="small text-muted mb-0">
                        <strong>Note:</strong> Page keys cannot be changed. Content and titles can be updated.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <?php if ($edit_page): ?>
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Edit Page: <?php echo htmlspecialchars($edit_page['title']); ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="page_id" value="<?php echo $edit_page['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Page Key (Read-only)</label>
                                <input type="text" class="form-control" value="<?php echo $edit_page['page_key']; ?>" disabled>
                            </div>
                            
                            <div class="form-outline mb-3">
                                <input type="text" name="title" class="form-control" 
                                       value="<?php echo htmlspecialchars($edit_page['title']); ?>" required />
                                <label class="form-label">Page Title</label>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Page Content</label>
                                <textarea name="content" id="pageContent" class="form-control" rows="15" required><?php echo htmlspecialchars($edit_page['content']); ?></textarea>
                                <small class="text-muted">You can use HTML tags for formatting.</small>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Preview URL:</strong> 
                                <a href="<?php echo SITE_URL; ?>/page.php?page=<?php echo $edit_page['page_key']; ?>" target="_blank">
                                    <?php echo SITE_URL; ?>/page.php?page=<?php echo $edit_page['page_key']; ?>
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update Page
                            </button>
                            <a href="pages.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
                        </form>
                    </div>
                </div>
                
                <!-- HTML Formatting Help -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">HTML Formatting Guide</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Headings:</strong></p>
                                <code>&lt;h3&gt;Heading&lt;/h3&gt;</code>
                                
                                <p class="mt-3"><strong>Paragraphs:</strong></p>
                                <code>&lt;p&gt;Text here&lt;/p&gt;</code>
                                
                                <p class="mt-3"><strong>Bold:</strong></p>
                                <code>&lt;strong&gt;Bold text&lt;/strong&gt;</code>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Links:</strong></p>
                                <code>&lt;a href="url"&gt;Link&lt;/a&gt;</code>
                                
                                <p class="mt-3"><strong>Lists:</strong></p>
                                <code>&lt;ul&gt;&lt;li&gt;Item&lt;/li&gt;&lt;/ul&gt;</code>
                                
                                <p class="mt-3"><strong>Line Break:</strong></p>
                                <code>&lt;br&gt;</code>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                        <h4>Select a Page to Edit</h4>
                        <p class="text-muted">Choose a page from the list on the left to edit its content.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
#pageContent {
    font-family: 'Courier New', monospace;
    font-size: 14px;
}
</style>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
