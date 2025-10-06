<?php
require_once 'config.php';
require_once 'helpers.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireAdmin();

$conn = getDBConnection();
$error_message = "";
$success_message = "";

// Get categories for dropdown
$categories = getCategories($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error_message = "Invalid request. Please try again.";
    } else {
        try {
            // Sanitize and validate input
            $name = sanitizeInput($_POST['name']);
            $price = floatval($_POST['price']);
            $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null;
            $description = sanitizeInput($_POST['description']);
            $stock = intval($_POST['stock']);
            $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
            $sku = generateSKU();
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            
            // Validate required fields
            if (empty($name) || $price <= 0) {
                throw new Exception("Please fill in all required fields with valid values.");
            }
            
            if ($sale_price !== null && $sale_price >= $price) {
                throw new Exception("Sale price must be less than regular price.");
            }
            
            if ($stock < 0) {
                throw new Exception("Stock quantity cannot be negative.");
            }
            
            // Insert product
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, sale_price, stock, category_id, sku, is_active, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssddiisii", $name, $description, $price, $sale_price, $stock, $category_id, $sku, $is_active, $is_featured);
            
            if ($stmt->execute()) {
                $product_id = $conn->insert_id;
                
                // Handle image uploads
                if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                    $uploaded_images = [];
                    $total_images = count($_FILES['images']['name']);
                    
                    for ($i = 0; $i < $total_images; $i++) {
                        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                            $file = [
                                'name' => $_FILES['images']['name'][$i],
                                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                                'error' => $_FILES['images']['error'][$i],
                                'size' => $_FILES['images']['size'][$i]
                            ];
                            
                            $filename = handleImageUpload($file);
                            if ($filename) {
                                // Insert image record
                                $is_primary = ($i === 0) ? 1 : 0; // First image is primary
                                $img_stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)");
                                $img_stmt->bind_param("isii", $product_id, $filename, $is_primary, $i);
                                $img_stmt->execute();
                                $uploaded_images[] = $filename;
                            }
                        }
                    }
                }
                
                header("Location: products.php?success=Product added successfully");
                exit;
            } else {
                throw new Exception("Error adding product: " . $conn->error);
            }
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    }
}

$page_title = "Add Product";
$show_breadcrumb = true;

<?php
$additional_css = '
<style>
.image-preview {
    display: none;
    margin-top: 10px;
}
.image-preview img {
    max-width: 150px;
    max-height: 150px;
    margin: 5px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
</style>';

$additional_js = '
<script>
function previewImages(event) {
    const files = event.target.files;
    const preview = document.getElementById("image-preview");
    preview.innerHTML = "";
    
    if (files.length > 0) {
        preview.style.display = "block";
        
        for (let i = 0; i < Math.min(files.length, 5); i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.createElement("img");
                img.src = e.target.result;
                img.className = "img-thumbnail";
                preview.appendChild(img);
            }
            
            reader.readAsDataURL(file);
        }
        
        if (files.length > 5) {
            const warning = document.createElement("p");
            warning.className = "text-warning";
            warning.textContent = "Only first 5 images will be uploaded.";
            preview.appendChild(warning);
        }
    } else {
        preview.style.display = "none";
    }
}
</script>';

$content = '
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Product</h4>
            </div>
            <div class="card-body">
                ' . (!empty($error_message) ? '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>' . htmlspecialchars($error_message) . '</div>' : '') . '
                
                <form method="POST" enctype="multipart/form-data" id="productForm">
                    <input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="' . (isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '') . '" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">SKU</label>
                                <input type="text" class="form-control" value="' . generateSKU() . '" readonly>
                                <small class="text-muted">Auto-generated</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Regular Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="price" class="form-control" step="0.01" min="0.01" value="' . (isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '') . '" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sale Price (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="sale_price" class="form-control" step="0.01" min="0.01" value="' . (isset($_POST['sale_price']) ? htmlspecialchars($_POST['sale_price']) : '') . '">
                                </div>
                                <small class="text-muted">Leave empty if no sale price</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Select Category</option>';
                                    foreach ($categories as $category) {
                                        $selected = (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : '';
                                        $content .= '<option value="' . $category['id'] . '" ' . $selected . '>' . htmlspecialchars($category['name']) . '</option>';
                                    }
                                    $content .= '
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" min="0" value="' . (isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : '0') . '">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Product description...">' . (isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '') . '</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Images</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple onchange="previewImages(event)">
                        <small class="text-muted">You can select multiple images (max 5). First image will be primary.</small>
                        <div id="image-preview" class="image-preview"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                                <label class="form-check-label" for="is_active">
                                    Active (Visible to customers)
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured">
                                <label class="form-check-label" for="is_featured">
                                    Featured Product
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Add Product
                        </button>
                        <a href="products.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Products
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>';

include 'layout.php';
?>
