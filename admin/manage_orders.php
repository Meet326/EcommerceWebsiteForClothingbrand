<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Database configuration - same as dashboard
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

// Handle order status updates
if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_status') {
        $order_id = intval($_POST['order_id']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
        if ($conn->query($query)) {
            $success_message = "Order status updated successfully!";
        }
    }
    
    if ($_POST['action'] == 'delete_order') {
        $order_id = intval($_POST['order_id']);
        
        // Delete order items first
        $conn->query("DELETE FROM order_items WHERE order_id = $order_id");
        
        // Delete order
        if ($conn->query("DELETE FROM orders WHERE id = $order_id")) {
            $success_message = "Order deleted successfully!";
        }
    }
}

// Get orders with user information - using same approach as dashboard
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Use the exact same query approach as the working dashboard
$orders_table = $conn->query("SHOW TABLES LIKE 'orders'");
$customers_table = $conn->query("SHOW TABLES LIKE 'customers'");

$orders = [];
if ($orders_table && $orders_table->num_rows > 0 && $customers_table && $customers_table->num_rows > 0) {
    // Build the main query - same as dashboard but with more details
    $main_query = "SELECT o.id, 
                          COALESCE(o.order_number, CONCAT('ORD-', o.id)) as order_number,
                          COALESCE(c.first_name, 'Unknown') as first_name, 
                          COALESCE(c.last_name, 'Customer') as last_name, 
                          c.email,
                          o.total_amount, 
                          COALESCE(o.status, 'pending') as status, 
                          o.created_at";
    
    $from_clause = " FROM orders o
                    LEFT JOIN users c ON o.user_id = c.id";
    
    $where_clause = " WHERE 1=1";
    
    // Add status filter if provided
    if (!empty($status_filter)) {
        $where_clause .= " AND COALESCE(o.status, 'pending') = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
    }
    
    // Add search filter if provided
    if (!empty($search)) {
        $search_term = mysqli_real_escape_string($conn, $search);
        $where_clause .= " AND (c.first_name LIKE '%$search_term%' OR c.last_name LIKE '%$search_term%' OR c.email LIKE '%$search_term%' OR o.id LIKE '%$search_term%' OR o.order_number LIKE '%$search_term%')";
    }
    
    $order_clause = " ORDER BY o.created_at DESC";
    
    $full_query = $main_query . $from_clause . $where_clause . $order_clause;
    
    $result = $conn->query($full_query);
    $result = $conn->query($full_query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Get customer name and email
        $customerName = $row['first_name'] . ' ' . $row['last_name'];
        $email = $row['email'];   // ✅ fixed undefined variable

        // Get item count for this order
        $item_count_query = "SELECT COUNT(*) as count FROM order_items WHERE order_id = " . $row['id'];
        $item_count_result = $conn->query($item_count_query);
        $row['item_count'] = $item_count_result ? $item_count_result->fetch_assoc()['count'] : 0;

        // Get items list for this order
        $items_query = "SELECT GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR ', ') as items
                       FROM order_items oi 
                       LEFT JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = " . $row['id'];
        $items_result = $conn->query($items_query);
        $row['items'] = $items_result ? $items_result->fetch_assoc()['items'] : '';

        $orders[] = $row;
    }
}

}

// Get order statistics - using MySQLi same as dashboard
$stats = [
    'total' => 0,
    'pending' => 0, 
    'processing' => 0,
    'shipped' => 0,
    'delivered' => 0,
    'cancelled' => 0
];

// Check if orders table exists
$orders_exist = $conn->query("SHOW TABLES LIKE 'orders'");
if ($orders_exist && $orders_exist->num_rows > 0) {
    $result = $conn->query("SELECT COUNT(*) as total FROM orders");
    if ($result) {
        $stats['total'] = $result->fetch_assoc()['total'];
    }
    
    // Check if status column exists
    $columns = $conn->query("SHOW COLUMNS FROM orders LIKE 'status'");
    if ($columns && $columns->num_rows > 0) {
        $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending' OR status IS NULL");
        if ($result) $stats['pending'] = $result->fetch_assoc()['count'];
        
        $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'processing'");
        if ($result) $stats['processing'] = $result->fetch_assoc()['count'];
        
        $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'shipped'");
        if ($result) $stats['shipped'] = $result->fetch_assoc()['count'];
        
        $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'delivered'");
        if ($result) $stats['delivered'] = $result->fetch_assoc()['count'];
        
        $result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'");
        if ($result) $stats['cancelled'] = $result->fetch_assoc()['count'];
    } else {
        // No status column, treat all orders as pending
        $stats['pending'] = $stats['total'];
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Panel</title>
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
        .status-badge {
            font-size: 0.8em;
            padding: 4px 8px;
        }
        .stats-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
        }
        .stats-card.pending {
            background: linear-gradient(45deg, #ffc107, #e0a800);
        }
        .stats-card.processing {
            background: linear-gradient(45deg, #17a2b8, #138496);
        }
        .stats-card.shipped {
            background: linear-gradient(45deg, #6610f2, #520dc2);
        }
        .stats-card.delivered {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }
        .stats-card.cancelled {
            background: linear-gradient(45deg, #dc3545, #c82333);
        }
        .filter-card {
            background-color: #f8f9fc;
            border-radius: 15px;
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
            <a class="nav-link active" href="manage_orders.php">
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
            <h1 class="h3 mb-0 text-gray-800">Manage Orders</h1>
        </div>

        <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Order Statistics -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card stats-card text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['total']; ?></h4>
                        <p class="mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card pending text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['pending']; ?></h4>
                        <p class="mb-0">Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card processing text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['processing']; ?></h4>
                        <p class="mb-0">Processing</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card shipped text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['shipped']; ?></h4>
                        <p class="mb-0">Shipped</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card delivered text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['delivered']; ?></h4>
                        <p class="mb-0">Delivered</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stats-card cancelled text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['cancelled']; ?></h4>
                        <p class="mb-0">Cancelled</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card filter-card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="status" class="form-label">Filter by Status</label>
                        <select class="form-select" name="status" id="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $status_filter == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $status_filter == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Orders</label>
                        <input type="text" class="form-control" name="search" id="search" 
                               placeholder="Order ID, Customer name or email" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="manage_orders.php" class="btn btn-secondary">
                                <i class="fas fa-reset"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Orders List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="ordersTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($customerName); ?></td>
                                <td><?php echo htmlspecialchars($email); ?></td>


                                <td>
                                    <span class="badge bg-info"><?php echo $order['item_count']; ?> items</span>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars(substr($order['items'], 0, 50)) . (strlen($order['items']) > 50 ? '...' : ''); ?></small>
                                </td>
                                <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <?php $current_status = $order['status'] ?? 'pending'; ?>
                                    <select class="form-select form-select-sm status-update" 
                                            data-order-id="<?php echo $order['id']; ?>" 
                                            style="width: auto;">
                                        <option value="pending" <?php echo $current_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $current_status == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="shipped" <?php echo $current_status == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="delivered" <?php echo $current_status == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $current_status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </td>
                                <td><?php echo isset($order['created_at']) ? date('M d, Y H:i', strtotime($order['created_at'])) : (isset($order['order_date']) ? date('M d, Y H:i', strtotime($order['order_date'])) : 'N/A'); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-info view-order" data-order-id="<?php echo $order['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-order" data-order-id="<?php echo $order['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    <!-- Order details will be loaded here -->
                </div>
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
            $('#ordersTable').DataTable({
                "pageLength": 25,
                "order": [[ 6, "desc" ]],
                "columnDefs": [
                    { "orderable": false, "targets": [7] }
                ]
            });

            // Update order status
            $('.status-update').change(function() {
                const orderId = $(this).data('order-id');
                const status = $(this).val();
                
                if (confirm('Are you sure you want to update the order status?')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="update_status">' +
                        '<input type="hidden" name="order_id" value="' + orderId + '">' +
                        '<input type="hidden" name="status" value="' + status + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });

            // View order details
            $('.view-order').click(function() {
                const orderId = $(this).data('order-id');
                
                // Load order details via AJAX
                $.get('get_order_details.php?id=' + orderId, function(data) {
                    $('#orderDetailsContent').html(data);
                    $('#orderModal').modal('show');
                }).fail(function() {
                    alert('Failed to load order details');
                });
            });

            // Delete order
            $('.delete-order').click(function() {
                const orderId = $(this).data('order-id');
                
                if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="delete_order">' +
                        '<input type="hidden" name="order_id" value="' + orderId + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
