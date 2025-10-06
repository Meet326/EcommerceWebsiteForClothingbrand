<?php
require_once 'config.php';

// Image processing functions
function handleImageUpload($file, $productId = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('File size too large. Maximum size: ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB');
    }

    // Validate file extension
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, ALLOWED_EXTENSIONS)) {
        throw new Exception('Invalid file type. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS));
    }

    // Generate unique filename
    $filename = uniqid() . '.' . $fileExtension;
    $targetPath = UPLOAD_PATH . 'products/' . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $filename;
    }

    throw new Exception('Failed to upload file');
}

function deleteImage($imagePath) {
    $fullPath = UPLOAD_PATH . 'products/' . $imagePath;
    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }
    return true;
}

// Product functions
function getCategories($conn) {
    $stmt = $conn->prepare("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name");
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getProductWithImages($conn, $productId) {
    // Get product details
    $stmt = $conn->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Get product images
        $stmt = $conn->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $product['images'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    return $product;
}

function getProductStats($conn) {
    $stats = [];
    
    // Total products
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    $stats['total_products'] = $result->fetch_assoc()['count'];
    
    // Active products
    $result = $conn->query("SELECT COUNT(*) as count FROM products WHERE is_active = 1");
    $stats['active_products'] = $result->fetch_assoc()['count'];
    
    // Low stock products (less than 10)
    $result = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 10 AND is_active = 1");
    $stats['low_stock'] = $result->fetch_assoc()['count'];
    
    // Total orders
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    $stats['total_orders'] = $result->fetch_assoc()['count'];
    
    // Total customers
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $stats['total_customers'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

// Format currency
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

// Format date
function formatDate($date) {
    return date('M j, Y g:i A', strtotime($date));
}

// Generate breadcrumbs
function generateBreadcrumb($current_page) {
    $breadcrumbs = [
        'dashboard.php' => 'Dashboard',
        'products.php' => 'Products',
        'add_product.php' => 'Add Product',
        'edit_product.php' => 'Edit Product',
        'categories.php' => 'Categories',
        'orders.php' => 'Orders'
    ];
    
    echo '<nav aria-label="breadcrumb">';
    echo '<ol class="breadcrumb">';
    echo '<li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>';
    
    if ($current_page !== 'dashboard.php') {
        if (isset($breadcrumbs[$current_page])) {
            echo '<li class="breadcrumb-item active">' . $breadcrumbs[$current_page] . '</li>';
        }
    }
    
    echo '</ol>';
    echo '</nav>';
}

// Session check function
function requireAdmin() {
    if (!isset($_SESSION['admin'])) {
        header("Location: ../login.html");
        exit;
    }
}

// Pagination helper
function paginate($conn, $table, $page, $perPage = 10, $where = "") {
    $offset = ($page - 1) * $perPage;
    
    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM $table";
    if ($where) {
        $countQuery .= " WHERE $where";
    }
    
    $result = $conn->query($countQuery);
    $total = $result->fetch_assoc()['total'];
    $totalPages = ceil($total / $perPage);
    
    return [
        'total' => $total,
        'totalPages' => $totalPages,
        'currentPage' => $page,
        'perPage' => $perPage,
        'offset' => $offset
    ];
}
?>
