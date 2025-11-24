<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$product_id = intval($_GET['id'] ?? 0);

if (!$product_id) {
    redirect(SITE_URL . '/admin/products.php');
}

$product = fetchOne("SELECT * FROM products WHERE id = ?", [$product_id]);

if (!$product) {
    redirect(SITE_URL . '/admin/products.php');
}

$errors = [];
$categories = fetchAll("SELECT * FROM categories ORDER BY name ASC");
$phone_models = fetchAll("SELECT * FROM phone_models ORDER BY brand, model_name ASC");

// Handle AJAX request to add new phone model
if (isset($_POST['ajax_add_model'])) {
    header('Content-Type: application/json');
    $brand = strtoupper(trim($_POST['brand']));
    $model_name = strtoupper(trim($_POST['model_name']));
    
    if (empty($brand) || empty($model_name)) {
        echo json_encode(['success' => false, 'message' => 'Brand and model name are required']);
        exit;
    }
    
    $slug = generateSlug($brand . ' ' . $model_name);
    
    // Check if model already exists
    $existing = fetchOne("SELECT id FROM phone_models WHERE slug = ?", [$slug]);
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'This model already exists']);
        exit;
    }
    
    try {
        executeQuery(
            "INSERT INTO phone_models (brand, model_name, slug) VALUES (?, ?, ?)",
            [$brand, $model_name, $slug]
        );
        $new_id = getDBConnection()->insert_id;
        echo json_encode([
            'success' => true, 
            'message' => 'Model added successfully',
            'id' => $new_id,
            'brand' => $brand,
            'model_name' => $model_name
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error adding model: ' . $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['ajax_add_model'])) {
    $name = strtoupper(sanitizeInput($_POST['name']));
    $description = sanitizeInput($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock_quantity']);
    $category_id = intval($_POST['category_id']);
    $phone_model_id = !empty($_POST['phone_model_id']) ? intval($_POST['phone_model_id']) : null;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new = isset($_POST['is_new_arrival']) ? 1 : 0;
    $is_bestseller = isset($_POST['is_best_seller']) ? 1 : 0;
    
    if (empty($name)) $errors[] = "Product name is required";
    if ($price <= 0) $errors[] = "Valid price is required";
    if ($stock < 0) $errors[] = "Valid stock quantity is required";
    
    if (empty($errors)) {
        $slug = generateSlug($name);
        
        executeQuery(
            "UPDATE products SET name=?, slug=?, description=?, price=?, stock_quantity=?, category_id=?, phone_model_id=?, is_featured=?, is_new_arrival=?, is_best_seller=? WHERE id=?",
            [$name, $slug, $description, $price, $stock, $category_id, $phone_model_id, $is_featured, $is_new, $is_bestseller, $product_id]
        );
        
        // Handle new image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $upload_dir = PRODUCT_IMAGE_PATH;
            
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] == 0) {
                    $file_name = time() . '_' . $key . '_' . $_FILES['images']['name'][$key];
                    $file_path = $upload_dir . '/' . $file_name;
                    
                    if (move_uploaded_file($tmp_name, $file_path)) {
                        $max_order = fetchOne("SELECT MAX(display_order) as max_order FROM product_images WHERE product_id = ?", [$product_id])['max_order'] ?? 0;
                        executeQuery(
                            "INSERT INTO product_images (product_id, image_path, display_order) VALUES (?, ?, ?)",
                            [$product_id, $file_name, $max_order + 1]
                        );
                    }
                }
            }
        }
        
        setFlashMessage("Product updated successfully", "success");
        redirect(SITE_URL . '/admin/products.php');
    }
}

$page_title = "Edit Product - Admin";
include __DIR__ . '/includes/admin-header.php';
?>

<div class="container-fluid my-4">
    <h2 class="mb-4"><i class="fas fa-edit"></i> Edit Product</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Product Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-outline mb-4">
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required />
                            <label class="form-label">Product Name</label>
                        </div>
                        
                        <div class="form-outline mb-4">
                            <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                            <label class="form-label">Description</label>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-outline mb-4">
                                    <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $product['price']; ?>" required />
                                    <label class="form-label">Price (₹)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline mb-4">
                                    <input type="number" name="stock_quantity" class="form-control" value="<?php echo $product['stock_quantity']; ?>" required />
                                    <label class="form-label">Stock Quantity</label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Existing Images -->
                        <?php
                        $existing_images = fetchAll("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, display_order ASC", [$product_id]);
                        if (!empty($existing_images)):
                        ?>
                        <div class="mb-4">
                            <label class="form-label">Current Images</label>
                            <div class="row g-2">
                                <?php foreach ($existing_images as $img): ?>
                                <div class="col-md-3">
                                    <div class="existing-image-item <?php echo $img['is_primary'] ? 'primary' : ''; ?>">
                                        <?php if ($img['is_primary']): ?>
                                        <span class="primary-badge">PRIMARY</span>
                                        <?php endif; ?>
                                        <img src="<?php echo PRODUCT_IMAGE_URL . '/' . $img['image_path']; ?>" alt="Product Image">
                                        <button type="button" class="remove-existing-image" data-image-id="<?php echo $img['id']; ?>">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <?php
                                        $img_path = PRODUCT_IMAGE_PATH . '/' . $img['image_path'];
                                        if (file_exists($img_path)) {
                                            list($width, $height) = getimagesize($img_path);
                                            $size_kb = round(filesize($img_path) / 1024, 2);
                                            echo '<div class="image-info">';
                                            echo '<strong>' . $width . 'x' . $height . 'px</strong><br>';
                                            echo 'Size: ' . $size_kb . ' KB';
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label class="form-label">Add More Images</label>
                            <input type="file" name="images[]" class="form-control" multiple accept="image/*" id="productImages" />
                            <small class="text-muted d-block mb-2">You can select multiple images.</small>
                            <small class="text-muted d-block"><strong>Recommended:</strong> 800x800px or higher, JPG/PNG format</small>
                            
                            <!-- Image Preview Container -->
                            <div id="imagePreviewContainer" class="mt-3 row g-2"></div>
                        </div>
                    </div>
                </div>
                
                <style>
                    .existing-image-item, .image-preview-item {
                        position: relative;
                        border: 2px solid #e0e0e0;
                        border-radius: 8px;
                        padding: 10px;
                        background: #f8f9fa;
                    }
                    .existing-image-item.primary, .image-preview-item.primary {
                        border-color: #1266f1;
                        background: #e3f2fd;
                    }
                    .existing-image-item img, .image-preview-item img {
                        width: 100%;
                        height: 150px;
                        object-fit: cover;
                        border-radius: 4px;
                    }
                    .image-info {
                        font-size: 11px;
                        margin-top: 5px;
                        color: #666;
                    }
                    .primary-badge {
                        position: absolute;
                        top: 15px;
                        right: 15px;
                        background: #1266f1;
                        color: white;
                        padding: 2px 8px;
                        border-radius: 4px;
                        font-size: 10px;
                        font-weight: bold;
                        z-index: 2;
                    }
                    .remove-existing-image {
                        position: absolute;
                        top: 15px;
                        left: 15px;
                        background: #dc3545;
                        color: white;
                        border: none;
                        border-radius: 50%;
                        width: 24px;
                        height: 24px;
                        cursor: pointer;
                        font-size: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        z-index: 2;
                    }
                </style>
                
                <script>
                // Image preview for new uploads
                document.getElementById('productImages').addEventListener('change', function(e) {
                    const container = document.getElementById('imagePreviewContainer');
                    container.innerHTML = '';
                    
                    Array.from(e.target.files).forEach((file, index) => {
                        const reader = new FileReader();
                        
                        reader.onload = function(event) {
                            const img = new Image();
                            img.onload = function() {
                                const col = document.createElement('div');
                                col.className = 'col-md-3';
                                
                                const previewItem = document.createElement('div');
                                previewItem.className = 'image-preview-item';
                                
                                const imgElement = document.createElement('img');
                                imgElement.src = event.target.result;
                                
                                const info = document.createElement('div');
                                info.className = 'image-info';
                                const sizeKB = (file.size / 1024).toFixed(2);
                                info.innerHTML = `
                                    <strong>${img.width}x${img.height}px</strong><br>
                                    Size: ${sizeKB} KB<br>
                                    ${img.width >= 800 && img.height >= 800 ? '<span class="text-success">✓ Good resolution</span>' : '<span class="text-warning">⚠ Low resolution</span>'}
                                `;
                                
                                previewItem.appendChild(imgElement);
                                previewItem.appendChild(info);
                                col.appendChild(previewItem);
                                container.appendChild(col);
                            };
                            img.src = event.target.result;
                        };
                        
                        reader.readAsDataURL(file);
                    });
                });
                
                // Remove existing image
                document.querySelectorAll('.remove-existing-image').forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (confirm('Are you sure you want to delete this image?')) {
                            const imageId = this.getAttribute('data-image-id');
                            fetch('<?php echo SITE_URL; ?>/ajax/delete-product-image.php', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                                body: 'image_id=' + imageId
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    this.closest('.col-md-3').remove();
                                } else {
                                    alert('Failed to delete image');
                                }
                            });
                        }
                    });
                });
                </script>
            </div>
            
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Categories & Tags</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Phone Model (Optional)</label>
                            <input type="text" id="modelSearchInput" class="form-control" placeholder="Search or type to add new model..." autocomplete="off" value="<?php 
                                if ($product['phone_model_id']) {
                                    $selected_model = array_filter($phone_models, fn($m) => $m['id'] == $product['phone_model_id']);
                                    if (!empty($selected_model)) {
                                        $sm = reset($selected_model);
                                        echo htmlspecialchars($sm['brand'] . ' - ' . $sm['model_name']);
                                    }
                                }
                            ?>">
                            <input type="hidden" name="phone_model_id" id="phoneModelId" value="<?php echo $product['phone_model_id'] ?? ''; ?>">
                            <div id="modelSearchResults" class="list-group mt-1" style="display: none; max-height: 250px; overflow-y: auto; position: absolute; z-index: 1000; width: calc(100% - 30px);"></div>
                            <small class="text-muted">Type to search existing models or add a new one</small>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="featured" <?php echo $product['is_featured'] ? 'checked' : ''; ?> />
                            <label class="form-check-label" for="featured">Featured Product</label>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_new_arrival" id="new" <?php echo $product['is_new_arrival'] ? 'checked' : ''; ?> />
                            <label class="form-check-label" for="new">New Arrival</label>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="is_best_seller" id="bestseller" <?php echo $product['is_best_seller'] ? 'checked' : ''; ?> />
                            <label class="form-check-label" for="bestseller">Best Seller</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-save"></i> Update Product
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Phone models data
const phoneModels = <?php echo json_encode($phone_models); ?>;

// Model search functionality
const modelSearchInput = document.getElementById('modelSearchInput');
const modelSearchResults = document.getElementById('modelSearchResults');
const phoneModelId = document.getElementById('phoneModelId');

modelSearchInput.addEventListener('input', function() {
    const query = this.value.trim();
    
    if (query.length < 1) {
        modelSearchResults.style.display = 'none';
        phoneModelId.value = '';
        return;
    }
    
    const queryUpper = query.toUpperCase();
    
    const filtered = phoneModels.filter(model => {
        const brandUpper = (model.brand || '').toUpperCase();
        const modelNameUpper = (model.model_name || '').toUpperCase();
        const fullName = brandUpper + ' - ' + modelNameUpper;
        return brandUpper.includes(queryUpper) || modelNameUpper.includes(queryUpper) || fullName.includes(queryUpper);
    });
    
    modelSearchResults.innerHTML = '';
    
    if (filtered.length === 0) {
        // Show "Add this model" option when no results found
        const addItem = document.createElement('a');
        addItem.href = '#';
        addItem.className = 'list-group-item list-group-item-action list-group-item-success';
        addItem.innerHTML = `<i class="fas fa-plus-circle"></i> <strong>Add "${queryUpper}"</strong> as new model`;
        addItem.onclick = function(e) {
            e.preventDefault();
            addNewModelQuick(queryUpper);
        };
        modelSearchResults.appendChild(addItem);
        modelSearchResults.style.display = 'block';
        return;
    }
    
    // Show matching models
    filtered.forEach(model => {
        const item = document.createElement('a');
        item.href = '#';
        item.className = 'list-group-item list-group-item-action';
        item.innerHTML = `<strong>${model.brand}</strong> - ${model.model_name}`;
        item.onclick = function(e) {
            e.preventDefault();
            modelSearchInput.value = model.brand + ' - ' + model.model_name;
            phoneModelId.value = model.id;
            modelSearchResults.style.display = 'none';
        };
        modelSearchResults.appendChild(item);
    });
    
    // Add option to create new model at the bottom
    if (query.length >= 2) {
        const addItem = document.createElement('a');
        addItem.href = '#';
        addItem.className = 'list-group-item list-group-item-action list-group-item-light border-top';
        addItem.innerHTML = `<i class="fas fa-plus-circle text-success"></i> <strong>Add "${queryUpper}"</strong> as new model`;
        addItem.onclick = function(e) {
            e.preventDefault();
            addNewModelQuick(queryUpper);
        };
        modelSearchResults.appendChild(addItem);
    }
    
    modelSearchResults.style.display = 'block';
});

// Close search results when clicking outside
document.addEventListener('click', function(e) {
    if (!modelSearchInput.contains(e.target) && !modelSearchResults.contains(e.target)) {
        modelSearchResults.style.display = 'none';
    }
});

// Quick add new model function
function addNewModelQuick(modelText) {
    // Parse the input - try to extract brand and model
    // Format could be "BRAND MODEL" or just "MODEL"
    const parts = modelText.trim().split(/[\s-]+/);
    let brand, modelName;
    
    if (parts.length >= 2) {
        // First word is brand, rest is model name
        brand = parts[0].toUpperCase();
        modelName = parts.slice(1).join(' ').toUpperCase();
    } else {
        // Single word - ask user to specify brand
        brand = prompt('Enter the BRAND name (e.g., APPLE, SAMSUNG):');
        if (!brand) return;
        brand = brand.trim().toUpperCase();
        modelName = modelText.toUpperCase();
    }
    
    if (!brand || !modelName) {
        alert('Both brand and model name are required');
        return;
    }
    
    // Show loading in search box
    modelSearchInput.value = 'Adding model...';
    modelSearchInput.disabled = true;
    
    // Send AJAX request
    fetch(window.location.href, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `ajax_add_model=1&brand=${encodeURIComponent(brand)}&model_name=${encodeURIComponent(modelName)}`
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text();
    })
    .then(text => {
        console.log('Response text:', text);
        try {
            const data = JSON.parse(text);
            if (data.success) {
                // Add to phoneModels array
                phoneModels.push({
                    id: data.id,
                    brand: data.brand,
                    model_name: data.model_name
                });
                
                // Set the search input with new model
                modelSearchInput.value = data.brand + ' - ' + data.model_name;
                phoneModelId.value = data.id;
                modelSearchResults.style.display = 'none';
                
                // Show success message
                alert('✓ Model added successfully: ' + data.brand + ' - ' + data.model_name);
            } else {
                alert('Error: ' + (data.message || 'Failed to add model'));
                modelSearchInput.value = '';
            }
        } catch (e) {
            console.error('JSON parse error:', e);
            alert('Server error: ' + text.substring(0, 100));
            modelSearchInput.value = '';
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('Error: ' + error.message);
        modelSearchInput.value = '';
    })
    .finally(() => {
        modelSearchInput.disabled = false;
    });
}
</script>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
