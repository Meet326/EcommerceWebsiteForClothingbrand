<?php
session_start();
include '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Check if required columns exist first
$stmt = $pdo->query("DESCRIBE products");
$columns = $stmt->fetchAll();
$existing_columns = array_column($columns, 'Field');

$has_size = in_array('size', $existing_columns);
$has_color = in_array('color', $existing_columns);
$has_gender = in_array('gender', $existing_columns);

// Handle product actions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = $_POST['name'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $category_id = $_POST['category_id'];
                $stock_quantity = $_POST['stock_quantity'];
                $size = isset($_POST['size']) ? $_POST['size'] : '';
                $color = isset($_POST['color']) ? $_POST['color'] : '';
                $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
                
                // Handle image upload
                $image_url = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../uploads/products/';
                    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $new_filename = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image_url = 'uploads/products/' . $new_filename;
                    }
                }
                
                // Build dynamic INSERT query based on existing columns
                $insert_fields = "name, description, price, category_id, stock_quantity, image_url";
                $insert_values = "?, ?, ?, ?, ?, ?";
                $params = [$name, $description, $price, $category_id, $stock_quantity, $image_url];
                
                if ($has_size) {
                    $insert_fields .= ", size";
                    $insert_values .= ", ?";
                    $params[] = $size;
                }
                if ($has_color) {
                    $insert_fields .= ", color";
                    $insert_values .= ", ?";
                    $params[] = $color;
                }
                if ($has_gender) {
                    $insert_fields .= ", gender";
                    $insert_values .= ", ?";
                    $params[] = $gender;
                }
                
                $stmt = $pdo->prepare("INSERT INTO products ({$insert_fields}) VALUES ({$insert_values})");
                $stmt->execute($params);
                $success_message = "Product added successfully!";
                break;
                
            case 'edit':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $category_id = $_POST['category_id'];
                $stock_quantity = $_POST['stock_quantity'];
                $size = isset($_POST['size']) ? $_POST['size'] : '';
                $color = isset($_POST['color']) ? $_POST['color'] : '';
                $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
                
                // Handle image upload
                $image_url = '';
                $has_new_image = false;
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../uploads/products/';
                    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $new_filename = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image_url = 'uploads/products/' . $new_filename;
                        $has_new_image = true;
                    }
                }
                
                // Build dynamic UPDATE query based on existing columns
                $update_fields = "name = ?, description = ?, price = ?, category_id = ?, stock_quantity = ?";
                $params = [$name, $description, $price, $category_id, $stock_quantity];
                
                if ($has_size) {
                    $update_fields .= ", size = ?";
                    $params[] = $size;
                }
                if ($has_color) {
                    $update_fields .= ", color = ?";
                    $params[] = $color;
                }
                if ($has_gender) {
                    $update_fields .= ", gender = ?";
                    $params[] = $gender;
                }
                if ($has_new_image) {
                    $update_fields .= ", image_url = ?";
                    $params[] = $image_url;
                }
                
                $params[] = $id; // Add WHERE id parameter
                
                $stmt = $pdo->prepare("UPDATE products SET {$update_fields} WHERE id = ?");
                $stmt->execute($params);
                $success_message = "Product updated successfully!";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $success_message = "Product deleted successfully!";
                break;
        }
    }
}

// Check if required columns exist
$stmt = $pdo->query("DESCRIBE products");
$columns = $stmt->fetchAll();
$existing_columns = array_column($columns, 'Field');

$has_size = in_array('size', $existing_columns);
$has_color = in_array('color', $existing_columns);
$has_gender = in_array('gender', $existing_columns);

// Build dynamic query based on existing columns
$select_fields = "p.*, c.name as category_name";
if ($has_size) $select_fields .= ", p.size";
if ($has_color) $select_fields .= ", p.color";
if ($has_gender) $select_fields .= ", p.gender";

// Get all products with category names
$products = $pdo->query("
    SELECT {$select_fields}
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
")->fetchAll();

// Get categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Get product for editing if requested
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-radius: 8px;
            margin: 5px 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            border-radius: 15px;
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
        }
        .table th {
            background-color: #f8f9fc;
            border-top: none;
            font-weight: 600;
            color: #5a5c69;
        }
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .stock-badge {
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-3">
            <h4><i class="fas fa-store"></i> Clothing Store</h4>
            <hr style="border-color: rgba(255,255,255,0.2);">
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="admin_dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link active" href="manage_products.php">
                <i class="fas fa-box"></i> Manage Products
            </a>
            <a class="nav-link" href="manage_orders.php">
                <i class="fas fa-shopping-cart"></i> Manage Orders
            </a>
            <a class="nav-link" href="manage_customers.php">
                <i class="fas fa-users"></i> Manage Customers
            </a>
            <a class="nav-link" href="view_reports.php">
                <i class="fas fa-chart-bar"></i> View Reports
            </a>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manage Products</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
                <i class="fas fa-plus"></i> Add New Product
            </button>
        </div>

        <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Products List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Size</th>
                                <th>Color</th>
                                <th>Gender</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($product['image_url'])): ?>
                                        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="Product Image" class="product-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="product-image bg-light d-flex align-items-center justify-content-center" style="display: none;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                                <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <span class="badge stock-badge <?php echo $product['stock_quantity'] < 10 ? 'bg-danger' : ($product['stock_quantity'] < 50 ? 'bg-warning' : 'bg-success'); ?>">
                                        <?php echo $product['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td><?php echo isset($product['size']) ? htmlspecialchars($product['size']) : 'N/A'; ?></td>
                                <td><?php echo isset($product['color']) ? htmlspecialchars($product['color']) : 'N/A'; ?></td>
                                <td><?php echo isset($product['gender']) ? ucfirst($product['gender']) : 'N/A'; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-product" 
                                            data-id="<?php echo $product['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                            data-description="<?php echo htmlspecialchars($product['description']); ?>"
                                            data-price="<?php echo $product['price']; ?>"
                                            data-category="<?php echo $product['category_id']; ?>"
                                            data-stock="<?php echo $product['stock_quantity']; ?>"
                                            data-size="<?php echo isset($product['size']) ? htmlspecialchars($product['size']) : ''; ?>"
                                            data-color="<?php echo isset($product['color']) ? htmlspecialchars($product['color']) : ''; ?>"
                                            data-gender="<?php echo isset($product['gender']) ? $product['gender'] : ''; ?>"
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-product" data-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="productForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add" id="formAction">
                        <input type="hidden" name="id" id="productId">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>">
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price (₹)</label>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stock_quantity" class="form-label">Stock Quantity</label>
                                    <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="size" class="form-label">Size</label>
                                    <select class="form-select" id="size" name="size" required>
                                        <option value="">Select Size</option>
                                        <option value="XS">XS</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                        <option value="XXL">XXL</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color" class="form-label">Color</label>
                                    <input type="text" class="form-control" id="color" name="color" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="men">Men</option>
                                        <option value="women">Women</option>
                                        <option value="unisex">Unisex</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="form-text text-muted">Accepted formats: JPG, PNG, GIF. Max size: 5MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#productsTable').DataTable({
                "pageLength": 25,
                "order": [[ 1, "asc" ]],
                "columnDefs": [
                    { "orderable": false, "targets": [0, 8] }
                ]
            });

            // Edit product
            $('.edit-product').click(function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const description = $(this).data('description');
                const price = $(this).data('price');
                const category = $(this).data('category');
                const stock = $(this).data('stock');
                const size = $(this).data('size');
                const color = $(this).data('color');
                const gender = $(this).data('gender');

                $('#productModalLabel').text('Edit Product');
                $('#formAction').val('edit');
                $('#productId').val(id);
                $('#name').val(name);
                $('#description').val(description);
                $('#price').val(price);
                $('#category_id').val(category);
                $('#stock_quantity').val(stock);
                $('#size').val(size);
                $('#color').val(color);
                $('#gender').val(gender);
                $('#submitBtn').text('Update Product');

                $('#productModal').modal('show');
            });

            // Delete product
            $('.delete-product').click(function() {
                const id = $(this).data('id');
                if (confirm('Are you sure you want to delete this product?')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="delete">' +
                        '<input type="hidden" name="id" value="' + id + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });

            // Reset modal on close
            $('#productModal').on('hidden.bs.modal', function () {
                $('#productModalLabel').text('Add New Product');
                $('#formAction').val('add');
                $('#productId').val('');
                $('#productForm')[0].reset();
                $('#submitBtn').text('Add Product');
            });
        });
    </script>
</body>
</html>
