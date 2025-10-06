<?php
session_start();
include '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Get date range from request
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Sales Overview
$sales_query = "
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order_value,
        COUNT(DISTINCT user_id) as unique_customers
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
";
$stmt = $pdo->prepare($sales_query);
$stmt->execute([$start_date, $end_date]);
$sales_overview = $stmt->fetch();

// Monthly Sales Data for Chart
$monthly_sales_query = "
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as orders,
        SUM(total_amount) as revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month
";
$monthly_sales = $pdo->query($monthly_sales_query)->fetchAll();

// Top Products
$top_products_query = "
    SELECT 
        p.name,
        p.price,
        SUM(oi.quantity) as total_sold,
        SUM(oi.quantity * oi.price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 10
";
$stmt = $pdo->prepare($top_products_query);
$stmt->execute([$start_date, $end_date]);
$top_products = $stmt->fetchAll();

// Top Customers
$top_customers_query = "
    SELECT 
        u.first_name,
        u.last_name,
        u.email,
        COUNT(o.id) as total_orders,
        SUM(o.total_amount) as total_spent
    FROM users u
    JOIN orders o ON u.id = o.user_id
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY u.id
    ORDER BY total_spent DESC
    LIMIT 10
";
$stmt = $pdo->prepare($top_customers_query);
$stmt->execute([$start_date, $end_date]);
$top_customers = $stmt->fetchAll();

// Order Status Distribution
$order_status_query = "
    SELECT 
        status,
        COUNT(*) as count,
        SUM(total_amount) as revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY status
";
$stmt = $pdo->prepare($order_status_query);
$stmt->execute([$start_date, $end_date]);
$order_status = $stmt->fetchAll();

// Category Performance
$category_performance_query = "
    SELECT 
        c.name as category_name,
        COUNT(DISTINCT oi.order_id) as orders,
        SUM(oi.quantity) as items_sold,
        SUM(oi.quantity * oi.price) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY c.id
    ORDER BY revenue DESC
";
$stmt = $pdo->prepare($category_performance_query);
$stmt->execute([$start_date, $end_date]);
$category_performance = $stmt->fetchAll();

// Daily Sales for the selected period
$daily_sales_query = "
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as orders,
        SUM(total_amount) as revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY date
";
$stmt = $pdo->prepare($daily_sales_query);
$stmt->execute([$start_date, $end_date]);
$daily_sales = $stmt->fetchAll();

// Low Stock Products
$low_stock_query = "
    SELECT 
        name,
        stock_quantity,
        price
    FROM products 
    WHERE stock_quantity < 10
    ORDER BY stock_quantity ASC
    LIMIT 10
";
$low_stock_products = $pdo->query($low_stock_query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reports - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stats-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
        }
        .stats-card.revenue {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }
        .stats-card.orders {
            background: linear-gradient(45deg, #17a2b8, #138496);
        }
        .stats-card.customers {
            background: linear-gradient(45deg, #ffc107, #e0a800);
        }
        .stats-card.avg-order {
            background: linear-gradient(45deg, #6610f2, #520dc2);
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }
        .filter-card {
            background-color: #f8f9fc;
            border-radius: 15px;
        }
        .table th {
            background-color: #f8f9fc;
            border-top: none;
            font-weight: 600;
            color: #5a5c69;
        }
        .progress-custom {
            height: 8px;
            border-radius: 10px;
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
            <a class="nav-link" href="manage_products.php">
                <i class="fas fa-box"></i> Manage Products
            </a>
            <a class="nav-link" href="manage_orders.php">
                <i class="fas fa-shopping-cart"></i> Manage Orders
            </a>
            <a class="nav-link" href="manage_customers.php">
                <i class="fas fa-users"></i> Manage Customers
            </a>
            <a class="nav-link active" href="view_reports.php">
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
            <h1 class="h3 mb-0 text-gray-800">Sales Reports & Analytics</h1>
            <button class="btn btn-primary" onclick="exportReport()">
                <i class="fas fa-download"></i> Export Report
            </button>
        </div>

        <!-- Date Range Filter -->
        <div class="card filter-card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" name="start_date" id="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" id="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Apply Filter
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="setQuickFilter('month')">This Month</button>
                            <button type="button" class="btn btn-secondary" onclick="setQuickFilter('year')">This Year</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sales Overview Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card revenue text-center">
                    <div class="card-body">
                        <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                        <h4>₹<?php echo number_format($sales_overview['total_revenue'] ?? 0, 2); ?></h4>
                        <p class="mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card orders text-center">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                        <h4><?php echo $sales_overview['total_orders'] ?? 0; ?></h4>
                        <p class="mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card customers text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h4><?php echo $sales_overview['unique_customers'] ?? 0; ?></h4>
                        <p class="mb-0">Unique Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card avg-order text-center">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h4>₹<?php echo number_format($sales_overview['avg_order_value'] ?? 0, 2); ?></h4>
                        <p class="mb-0">Avg Order Value</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sales Chart -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">Monthly Sales Trend</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status Distribution -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">Order Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Top Products -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_products as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><span class="badge bg-info"><?php echo $product['total_sold']; ?></span></td>
                                        <td><strong>₹<?php echo number_format($product['total_revenue'], 2); ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Customers -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">Top Customers</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Orders</th>
                                        <th>Total Spent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_customers as $customer): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($customer['email']); ?></small>
                                        </td>
                                        <td><span class="badge bg-info"><?php echo $customer['total_orders']; ?></span></td>
                                        <td><strong>₹<?php echo number_format($customer['total_spent'], 2); ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Category Performance -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">Category Performance</h6>
                    </div>
                    <div class="card-body">
                            <?php 
                            $revenues = array_column($category_performance, 'revenue');
                            $max_revenue = !empty($revenues) ? max($revenues) : 0;
                            ?>
                        <?php foreach ($category_performance as $category): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span><?php echo htmlspecialchars($category['category_name']); ?></span>
                                <span class="text-muted">₹<?php echo number_format($category['revenue'], 2); ?></span>
                            </div>
                            <div class="progress progress-custom">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     style="width: <?php echo ($category['revenue'] / $max_revenue) * 100; ?>%"></div>
                            </div>
                            <small class="text-muted"><?php echo $category['items_sold']; ?> items sold in <?php echo $category['orders']; ?> orders</small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php foreach ($low_stock_products as $product): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <small class="font-weight-bold"><?php echo htmlspecialchars($product['name']); ?></small>
                                <br>
                                <small class="text-muted">₹<?php echo number_format($product['price'], 2); ?></small>
                            </div>
                            <span class="badge bg-<?php echo $product['stock_quantity'] < 5 ? 'danger' : 'warning'; ?>">
                                <?php echo $product['stock_quantity']; ?> left
                            </span>
                        </div>
                        <hr>
                        <?php endforeach; ?>
                        <a href="manage_products.php" class="btn btn-warning btn-sm">
                            <i class="fas fa-box"></i> Manage Stock
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

    <script>
        // Monthly Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [<?php echo "'" . implode("','", array_column($monthly_sales, 'month')) . "'"; ?>],
                datasets: [{
                    label: 'Revenue (₹)',
                    data: [<?php echo implode(',', array_column($monthly_sales, 'revenue')); ?>],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Orders',
                    data: [<?php echo implode(',', array_column($monthly_sales, 'orders')); ?>],
                    borderColor: '#764ba2',
                    backgroundColor: 'rgba(118, 75, 162, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });

        // Order Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: [<?php echo "'" . implode("','", array_column($order_status, 'status')) . "'"; ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_column($order_status, 'count')); ?>],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#6610f2',
                        '#28a745',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Quick filter functions
        function setQuickFilter(type) {
            const today = new Date();
            let startDate, endDate;
            
            if (type === 'month') {
                startDate = new Date(today.getFullYear(), today.getMonth(), 1);
                endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            } else if (type === 'year') {
                startDate = new Date(today.getFullYear(), 0, 1);
                endDate = new Date(today.getFullYear(), 11, 31);
            }
            
            document.getElementById('start_date').value = startDate.toISOString().split('T')[0];
            document.getElementById('end_date').value = endDate.toISOString().split('T')[0];
        }

        // Export function
        function exportReport() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            window.open(`export_report.php?start_date=${startDate}&end_date=${endDate}`, '_blank');
        }
    </script>
</body>
</html>
