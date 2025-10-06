<?php
require_once 'config.php';
require_once 'helpers.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireAdmin();

$conn = getDBConnection();
$stats = getProductStats($conn);

// Get recent orders
$recent_orders = $conn->query("
    SELECT o.*, o.email as customer_email 
    FROM orders o 
    ORDER BY o.order_date DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get low stock products
$low_stock = $conn->query("
    SELECT name, stock 
    FROM products 
    WHERE stock < 10 AND is_active = 1 
    ORDER BY stock ASC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

$page_title = "Dashboard";
$show_breadcrumb = false;

$content = '
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Dashboard Overview</h1>
        <p class="text-muted">Welcome back! Here\'s what\'s happening with your store.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-uppercase mb-1">Total Products</h6>
                        <h2 class="mb-0">' . $stats['total_products'] . '</h2>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-box fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-uppercase mb-1">Active Products</h6>
                        <h2 class="mb-0">' . $stats['active_products'] . '</h2>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-uppercase mb-1">Low Stock</h6>
                        <h2 class="mb-0">' . $stats['low_stock'] . '</h2>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-uppercase mb-1">Total Orders</h6>
                        <h2 class="mb-0">' . $stats['total_orders'] . '</h2>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="add_product.php" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="categories.php" class="btn btn-info w-100">
                            <i class="fas fa-tags me-2"></i>Manage Categories
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="orders.php" class="btn btn-success w-100">
                            <i class="fas fa-list me-2"></i>View Orders
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="customers.php" class="btn btn-secondary w-100">
                            <i class="fas fa-users me-2"></i>View Customers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                ' . (empty($recent_orders) ? 
                '<div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent orders</p>
                </div>' :
                '<div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>');
                        
                        foreach ($recent_orders as $order) {
                            $content .= '<tr>
                                <td><strong>#' . $order['id'] . '</strong></td>
                                <td>' . htmlspecialchars($order['email'] ?? 'Guest') . '</td>
                                <td>' . formatCurrency($order['total_amount']) . '</td>
                                <td><span class="badge bg-info">Order Placed</span></td>
                                <td>' . date('M j, Y', strtotime($order['order_date'])) . '</td>
                            </tr>';
                        }
                        
                        if (!empty($recent_orders)) {
                            $content .= '</tbody>
                    </table>
                </div>';
                        }
                        
                $content .= '
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Alert</h5>
                <a href="products.php" class="btn btn-sm btn-outline-warning">Manage</a>
            </div>
            <div class="card-body">
                ' . (empty($low_stock) ? 
                '<div class="text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="text-muted">All products in stock</p>
                </div>' :
                '<div class="list-group list-group-flush">');
                
                foreach ($low_stock as $product) {
                    $content .= '<div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>' . htmlspecialchars($product['name']) . '</span>
                        <span class="badge bg-' . ($product['stock'] < 5 ? 'danger' : 'warning') . ' rounded-pill">' . $product['stock'] . ' left</span>
                    </div>';
                }
                
                if (!empty($low_stock)) {
                    $content .= '</div>';
                }
                
                $content .= '
            </div>
        </div>
    </div>
</div>';

include 'layout.php';
?>
