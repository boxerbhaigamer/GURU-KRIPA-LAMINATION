<?php
require_once __DIR__ . '/config/config.php';

// Fetch spare parts products
$products = fetchAll("
    SELECT p.*, pi.image_path, c.name as category_name, pm.brand, pm.model_name
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN phone_models pm ON p.phone_model_id = pm.id
    WHERE c.slug = 'spare-parts'
    ORDER BY p.created_at DESC
");

// Fetch phone models for filter and organize by brand and series
$phone_models = fetchAll("SELECT * FROM phone_models ORDER BY brand, model_name ASC");

// Organize models by brand and series
$organized_models = [];
foreach ($phone_models as $model) {
    $brand = $model['brand'];
    $model_name = $model['model_name'];
    
    // Extract series from model name
    $series = '';
    if (preg_match('/^(\w+\s*\w*)\s+/', $model_name, $matches)) {
        $series = trim($matches[1]);
    } else {
        $series = $brand;
    }
    
    if (!isset($organized_models[$brand])) {
        $organized_models[$brand] = [];
    }
    if (!isset($organized_models[$brand][$series])) {
        $organized_models[$brand][$series] = [];
    }
    $organized_models[$brand][$series][] = $model;
}

$selected_model = $_GET['model'] ?? '';

if ($selected_model) {
    $products = fetchAll("
        SELECT p.*, pi.image_path, c.name as category_name, pm.brand, pm.model_name
        FROM products p
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN phone_models pm ON p.phone_model_id = pm.id
        WHERE c.slug = 'spare-parts' AND pm.slug = ?
        ORDER BY p.created_at DESC
    ", [$selected_model]);
}

$page_title = "Spare Parts - PhoneStore";
include __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-cog"></i> Spare Parts</h2>
    
    <!-- Model Filter -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Filter by Phone Model</h5>
        </div>
        <div class="card-body">
            <!-- Dropdown (visible by default) -->
            <select name="model" class="form-select" id="modelDropdown">
                <option value="">All Models</option>
                <?php 
                $current_brand = '';
                foreach ($phone_models as $model): 
                    if ($current_brand != $model['brand']) {
                        if ($current_brand != '') echo '</optgroup>';
                        echo '<optgroup label="' . $model['brand'] . '">';
                        $current_brand = $model['brand'];
                    }
                ?>
                    <option value="<?php echo $model['slug']; ?>" <?php echo $selected_model == $model['slug'] ? 'selected' : ''; ?>>
                        <?php echo $model['model_name']; ?>
                    </option>
                <?php endforeach; ?>
                <?php if ($current_brand != '') echo '</optgroup>'; ?>
            </select>
            
            <!-- Hierarchical Menu (hidden by default) -->
            <div class="hierarchical-menu" id="hierarchicalMenu" style="display: none;">
                <!-- Brand Column -->
                <div class="menu-column brand-column">
                    <div class="menu-item all-models">
                        <a href="spare-parts.php" class="menu-link <?php echo empty($selected_model) ? 'active' : ''; ?>">
                            All Models
                        </a>
                    </div>
                    <?php foreach ($organized_models as $brand => $series_list): ?>
                        <div class="menu-item brand-item" data-brand="<?php echo htmlspecialchars($brand); ?>">
                            <div class="menu-link brand-link">
                                <?php echo htmlspecialchars($brand); ?>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Series Column -->
                <div class="menu-column series-column hidden" id="seriesColumn"></div>
                
                <!-- Model Column -->
                <div class="menu-column model-column hidden" id="modelColumn"></div>
            </div>
            
            <!-- Hidden data for JavaScript -->
            <script id="menuData" type="application/json">
                <?php echo json_encode($organized_models); ?>
            </script>
        </div>
    </div>
    
    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No spare parts available<?php echo $selected_model ? ' for this model' : ''; ?>.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
/* Hierarchical Menu Styles - Multi-Column Layout */
.hierarchical-menu {
    display: flex;
    gap: 0;
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    overflow: hidden;
    min-height: 300px;
}

.menu-column {
    flex: 1;
    border-right: 1px solid #e0e0e0;
    overflow-y: auto;
    max-height: 400px;
}

.menu-column:last-child {
    border-right: none;
}

.menu-item {
    border-bottom: 1px solid #f0f0f0;
}

.menu-item:last-child {
    border-bottom: none;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #333;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
    font-size: 0.9rem;
}

.menu-link:hover {
    background-color: #f8f9fa;
    color: #1266f1;
}

.menu-link.active,
.menu-link.selected {
    background-color: #1266f1;
    color: white;
    font-weight: 600;
}

.menu-link i {
    font-size: 0.7rem;
    margin-left: auto;
}

.brand-column .menu-link {
    font-weight: 600;
}

.series-column {
    background-color: #fafafa;
}

.model-column {
    background-color: #f5f5f5;
}

.all-models .menu-link {
    font-weight: 600;
    background-color: #e8f4fd;
    color: #1266f1;
}

.menu-column.hidden {
    display: none;
}

@media (max-width: 767px) {
    .hierarchical-menu {
        flex-direction: column;
    }
    
    .menu-column {
        border-right: none;
        border-bottom: 2px solid #e0e0e0;
        max-height: 250px;
    }
    
    .menu-column:last-child {
        border-bottom: none;
    }
}

.menu-column::-webkit-scrollbar {
    width: 6px;
}

.menu-column::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.menu-column::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.menu-column::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modelDropdown = document.getElementById('modelDropdown');
    const hierarchicalMenu = document.getElementById('hierarchicalMenu');
    const seriesColumn = document.getElementById('seriesColumn');
    const modelColumn = document.getElementById('modelColumn');
    const menuData = JSON.parse(document.getElementById('menuData').textContent);
    const isMobile = window.matchMedia('(max-width: 767px)').matches;
    
    // When dropdown is clicked, show hierarchical menu and hide dropdown
    modelDropdown.addEventListener('click', function(e) {
        e.preventDefault();
        modelDropdown.style.display = 'none';
        hierarchicalMenu.style.display = 'flex';
    });
    
    // Handle brand selection
    const brandItems = document.querySelectorAll('.brand-item');
    brandItems.forEach(brandItem => {
        const brandLink = brandItem.querySelector('.brand-link');
        const brandName = brandItem.dataset.brand;
        
        const showSeries = () => {
            document.querySelectorAll('.brand-link').forEach(link => {
                link.classList.remove('selected');
            });
            brandLink.classList.add('selected');
            
            seriesColumn.classList.remove('hidden');
            seriesColumn.innerHTML = '';
            
            modelColumn.classList.add('hidden');
            modelColumn.innerHTML = '';
            
            const seriesList = menuData[brandName];
            Object.keys(seriesList).forEach(seriesName => {
                const seriesItem = document.createElement('div');
                seriesItem.className = 'menu-item series-item';
                seriesItem.dataset.series = seriesName;
                seriesItem.dataset.brand = brandName;
                
                const seriesLink = document.createElement('div');
                seriesLink.className = 'menu-link series-link';
                seriesLink.innerHTML = seriesName + ' <i class=\"fas fa-chevron-right\"></i>';
                
                seriesItem.appendChild(seriesLink);
                seriesColumn.appendChild(seriesItem);
                
                const showModels = () => {
                    document.querySelectorAll('.series-link').forEach(link => {
                        link.classList.remove('selected');
                    });
                    seriesLink.classList.add('selected');
                    
                    modelColumn.classList.remove('hidden');
                    modelColumn.innerHTML = '';
                    
                    const models = seriesList[seriesName];
                    models.forEach(model => {
                        const modelItem = document.createElement('div');
                        modelItem.className = 'menu-item model-item';
                        
                        const modelLink = document.createElement('a');
                        modelLink.className = 'menu-link model-link';
                        modelLink.href = '?model=' + model.slug;
                        modelLink.textContent = model.model_name;
                        
                        modelItem.appendChild(modelLink);
                        modelColumn.appendChild(modelItem);
                    });
                };
                
                if (isMobile) {
                    seriesLink.addEventListener('click', showModels);
                } else {
                    seriesItem.addEventListener('mouseenter', showModels);
                }
            });
        };
        
        if (isMobile) {
            brandLink.addEventListener('click', showSeries);
        } else {
            brandItem.addEventListener('mouseenter', showSeries);
        }
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
