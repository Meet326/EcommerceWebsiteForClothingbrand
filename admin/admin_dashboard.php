<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothing_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if database is properly set up
$database_setup_needed = false;
$setup_message = "";

try {
    $tables_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
    if (!$tables_check || $tables_check->num_rows == 0) {
        $database_setup_needed = true;
        $setup_message = "Database tables are not set up. Please run the database setup first.";
    }
} catch (Exception $e) {
    $database_setup_needed = true;
    $setup_message = "Database error: " . $e->getMessage();
}

// Get dashboard statistics
$stats = [];

// Initialize stats with default values
$stats = [
    'total_products' => 0,
    'total_orders' => 0, 
    'total_customers' => 0,
    'total_revenue' => 0
];

// Check if tables exist and get stats
$tables_exist = $conn->query("SHOW TABLES LIKE 'products'");
if ($tables_exist && $tables_exist->num_rows > 0) {
    // Check if status column exists
    $columns = $conn->query("SHOW COLUMNS FROM products LIKE 'status'");
    if ($columns && $columns->num_rows > 0) {
        $result = $conn->query("SELECT COUNT(*) as total FROM products WHERE status = 'active'");
    } else {
        $result = $conn->query("SELECT COUNT(*) as total FROM products");
    }
    if ($result) {
        $stats['total_products'] = $result->fetch_assoc()['total'];
    }
}

$tables_exist = $conn->query("SHOW TABLES LIKE 'orders'");
if ($tables_exist && $tables_exist->num_rows > 0) {
    $result = $conn->query("SELECT COUNT(*) as total FROM orders");
    if ($result) {
        $stats['total_orders'] = $result->fetch_assoc()['total'];
    }
    
    // Total revenue - check if status column exists
    $columns = $conn->query("SHOW COLUMNS FROM orders LIKE 'status'");
    if ($columns && $columns->num_rows > 0) {
        $result = $conn->query("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'completed'");
    } else {
        $result = $conn->query("SELECT SUM(total_amount) as revenue FROM orders");
    }
    if ($result) {
        $stats['total_revenue'] = $result->fetch_assoc()['revenue'] ?: 0;
    }
}

$tables_exist = $conn->query("SHOW TABLES LIKE 'customers'");
if ($tables_exist && $tables_exist->num_rows > 0) {
    // Check if status column exists
    $columns = $conn->query("SHOW COLUMNS FROM customers LIKE 'status'");
    if ($columns && $columns->num_rows > 0) {
        $result = $conn->query("SELECT COUNT(*) as total FROM customers WHERE status = 'active'");
    } else {
        $result = $conn->query("SELECT COUNT(*) as total FROM customers");
    }
    if ($result) {
        $stats['total_customers'] = $result->fetch_assoc()['total'];
    }
}

// Recent orders - only if both tables exist
$recent_orders = null;
$orders_table = $conn->query("SHOW TABLES LIKE 'orders'");
$customers_table = $conn->query("SHOW TABLES LIKE 'customers'");
if ($orders_table && $orders_table->num_rows > 0 && $customers_table && $customers_table->num_rows > 0) {
    // Check if required columns exist
    $order_columns = $conn->query("SHOW COLUMNS FROM orders");
    $customer_columns = $conn->query("SHOW COLUMNS FROM customers");
    
    if ($order_columns && $customer_columns) {
        $recent_orders_query = "SELECT o.id, 
                              COALESCE(o.order_number, CONCAT('ORD-', o.id)) as order_number,
                              COALESCE(c.first_name, 'Unknown') as first_name, 
                              COALESCE(c.last_name, 'Customer') as last_name, 
                              o.total_amount, 
                              COALESCE(o.status, 'pending') as status, 
                              o.created_at 
                              FROM orders o 
                              LEFT JOIN customers c ON o.customer_id = c.id 
                              ORDER BY o.created_at DESC 
                              LIMIT 5";
        $recent_orders = $conn->query($recent_orders_query);
    }
}

// Low stock products - only if products table exists
$low_stock = null;
$products_table = $conn->query("SHOW TABLES LIKE 'products'");
if ($products_table && $products_table->num_rows > 0) {
    // Check if required columns exist
    $columns = $conn->query("SHOW COLUMNS FROM products LIKE 'status'");
    if ($columns && $columns->num_rows > 0) {
        $low_stock_query = "SELECT name, COALESCE(stock_quantity, 0) as stock_quantity, COALESCE(category, 'Uncategorized') as category FROM products WHERE stock_quantity < 10 AND status = 'active' ORDER BY stock_quantity ASC LIMIT 5";
    } else {
        $low_stock_query = "SELECT name, COALESCE(stock_quantity, 0) as stock_quantity, COALESCE(category, 'Uncategorized') as category FROM products WHERE stock_quantity < 10 ORDER BY stock_quantity ASC LIMIT 5";
    }
    $low_stock = $conn->query($low_stock_query);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clothing Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .welcome-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .welcome-section h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .card-header h3 {
            color: #333;
            margin: 0;
        }

        .card-content {
            padding: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #cce7ff;
            color: #004085;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .low-stock {
            color: #e74c3c;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }

        .setup-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-left: 4px solid #fdcb6e;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .setup-warning h3 {
            color: #856404;
            margin-bottom: 10px;
        }

        .setup-warning p {
            color: #856404;
            margin-bottom: 15px;
        }

        .setup-btn {
            background: #fd79a8;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            display: inline-block;
            transition: background 0.3s ease;
        }

        .setup-btn:hover {
            background: #e84393;
            color: white;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">👔 Clothing Store Admin</div>
            <div class="user-info">
                <div class="user-avatar">👤</div>
                <div>
                    <div><?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? $_SESSION['admin_username']); ?></div>
                    <small>Administrator</small>
                </div>
                <a href="admin_logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if ($database_setup_needed): ?>
        <div class="setup-warning">
            <h3>⚠️ Database Setup Required</h3>
            <p><?php echo htmlspecialchars($setup_message); ?></p>
            <a href="setup_admin_database.php" class="setup-btn">🔧 Run Database Setup</a>
        </div>
        <?php endif; ?>
        
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? $_SESSION['admin_username']); ?>!</h1>
            <p>Here's what's happening with your store today.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_products']); ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_orders']); ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($stats['total_customers']); ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">₹<?php echo number_format($stats['total_revenue'], 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>📋 Recent Orders</h3>
                </div>
                <div class="card-content">
                    <?php if ($recent_orders && $recent_orders->num_rows > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo htmlspecialchars($order['order_number'] ?? $order['id']); ?></td>
                                    <td><?php echo htmlspecialchars(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? '')); ?></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">No recent orders found</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <h3>⚠️ Low Stock Alert</h3>
                </div>
                <div class="card-content">
                    <?php if ($low_stock && $low_stock->num_rows > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($product = $low_stock->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td class="low-stock"><?php echo $product['stock_quantity']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">All products are well stocked! 🎉</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="manage_products.php" class="action-btn">📦 Manage Products</a>
            <a href="manage_orders.php" class="action-btn">🛒 Manage Orders</a>
            <a href="manage_customers.php" class="action-btn">👥 Manage Customers</a>
            <a href="view_reports.php" class="action-btn">📊 View Reports</a>
            <a href="site_settings.php" class="action-btn">⚙️ Site Settings</a>
            <a href="admin_users.php" class="action-btn">👤 Admin Users</a>
        </div>
    </div>

    <script>
        // Auto-refresh dashboard every 5 minutes
        setTimeout(function() {
            location.reload();
        }, 300000);

        // Add some interactive effects
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
