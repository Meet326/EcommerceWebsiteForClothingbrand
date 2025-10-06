<?php
require_once 'config.php';
require_once 'helpers.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireAdmin();

$conn = getDBConnection();

// Handle success message
$success_message = "";
if (isset($_GET['success'])) {
    $success_message = htmlspecialchars($_GET['success']);
}

// Get products with images and category info
$products = $conn->query("
    SELECT p.*, c.name as category_name,
           pi.image_path as primary_image
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$page_title = "Products";
$show_breadcrumb = true;

$content = '
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Products Management</h1>
    <a href="add_product.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Product
    </a>
</div>

' . (!empty($success_message) ? '<div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i>' . $success_message . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>' : '') . '

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th width="80">Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($products as $product) {
    $price_display = formatCurrency($product['price']);
    if ($product['sale_price']) {
        $price_display = '<span class="text-decoration-line-through text-muted">' . formatCurrency($product['price']) . '</span><br>';
        $price_display .= '<span class="text-success fw-bold">' . formatCurrency($product['sale_price']) . '</span>';
    }
    
    $stock_class = 'success';
    if ($product['stock'] < 5) {
        $stock_class = 'danger';
    } elseif ($product['stock'] < 10) {
        $stock_class = 'warning';
    }
    
    $image_src = $product['primary_image'] 
        ? '../uploads/products/' . $product['primary_image'] 
        : 'https://via.placeholder.com/60x60?text=No+Image';
    
    $content .= '<tr>
        <td>
            <img src="' . $image_src . '" alt="Product" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
        </td>
        <td>
            <div class="fw-bold">' . htmlspecialchars($product['name']) . '</div>
            ' . (!empty($product['sku']) ? '<small class="text-muted">SKU: ' . htmlspecialchars($product['sku']) . '</small>' : '') . '
            ' . ($product['is_featured'] ? '<br><span class="badge bg-warning"><i class="fas fa-star me-1"></i>Featured</span>' : '') . '
        </td>
        <td>' . ($product['category_name'] ? htmlspecialchars($product['category_name']) : '<span class="text-muted">Uncategorized</span>') . '</td>
        <td>' . $price_display . '</td>
        <td><span class="badge bg-' . $stock_class . '">' . $product['stock'] . '</span></td>
        <td>
            <span class="badge bg-' . ($product['is_active'] ? 'success' : 'secondary') . '">
                ' . ($product['is_active'] ? 'Active' : 'Inactive') . '
            </span>
        </td>
        <td>' . date('M j, Y', strtotime($product['created_at'])) . '</td>
        <td>
            <div class="btn-group" role="group">
                <a href="edit_product.php?id=' . $product['id'] . '" class="btn btn-sm btn-outline-primary" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="delete_product.php?id=' . $product['id'] . '" class="btn btn-sm btn-outline-danger" title="Delete" 
                   onclick="return confirm(\'Are you sure you want to delete this product?\')"> 
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        </td>
    </tr>';
}

if (empty($products)) {
    $content .= '<tr>
        <td colspan="8" class="text-center py-4">
            <i class="fas fa-box fa-3x text-muted mb-3"></i>
            <p class="text-muted">No products found. <a href="add_product.php">Add your first product</a></p>
        </td>
    </tr>';
}

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>';

include 'layout.php';
?>
