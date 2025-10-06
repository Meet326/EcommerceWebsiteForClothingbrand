<?php
session_start();
include '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Handle customer actions
if ($_POST && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'update_status':
            $user_id = $_POST['user_id'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$status, $user_id]);
            $success_message = "Customer status updated successfully!";
            break;
            
        case 'delete_customer':
            $user_id = $_POST['user_id'];
            
            // First check if customer has orders
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $order_count = $stmt->fetchColumn();
            
            if ($order_count > 0) {
                $error_message = "Cannot delete customer with existing orders. Please handle orders first.";
            } else {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
                $stmt->execute([$user_id]);
                $success_message = "Customer deleted successfully!";
            }
            break;
            
        case 'reset_password':
            $user_id = $_POST['user_id'];
            $new_password = password_hash('password123', PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$new_password, $user_id]);
            $success_message = "Password reset successfully! New password: password123";
            break;
    }
}

// Get customers with statistics
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "
    SELECT u.*, 
           COUNT(DISTINCT o.id) as total_orders,
           COALESCE(SUM(o.total_amount), 0) as total_spent,
           MAX(o.created_at) as last_order_date
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'customer'
";

$params = [];
if ($search) {
    $query .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($status_filter) {
    $query .= " AND u.status = ?";
    $params[] = $status_filter;
}

$query .= " GROUP BY u.id ORDER BY u.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$customers = $stmt->fetchAll();

// Get customer statistics
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
    'active' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'active'")->fetchColumn(),
    'inactive' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'inactive'")->fetchColumn(),
    'with_orders' => $pdo->query("SELECT COUNT(DISTINCT user_id) FROM orders")->fetchColumn()
];

// Get customer details for modal
$customer_details = null;
if (isset($_GET['view'])) {
    $stmt = $pdo->prepare("
        SELECT u.*,
               COUNT(DISTINCT o.id) as total_orders,
               COALESCE(SUM(o.total_amount), 0) as total_spent,
               MAX(o.created_at) as last_order_date,
               MIN(o.created_at) as first_order_date
        FROM users u
        LEFT JOIN orders o ON u.id = o.user_id
        WHERE u.id = ? AND u.role = 'customer'
        GROUP BY u.id
    ");
    $stmt->execute([$_GET['view']]);
    $customer_details = $stmt->fetch();
    
    if ($customer_details) {
        // Get recent orders
        $stmt = $pdo->prepare("
            SELECT o.*, COUNT(oi.id) as item_count
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$_GET['view']]);
        $customer_orders = $stmt->fetchAll();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Admin Panel</title>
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
        .stats-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
        }
        .stats-card.active {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }
        .stats-card.inactive {
            background: linear-gradient(45deg, #dc3545, #c82333);
        }
        .stats-card.with-orders {
            background: linear-gradient(45deg, #17a2b8, #138496);
        }
        .filter-card {
            background-color: #f8f9fc;
            border-radius: 15px;
        }
        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .status-active {
            color: #28a745;
        }
        .status-inactive {
            color: #dc3545;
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
            <a class="nav-link active" href="manage_customers.php">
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
            <h1 class="h3 mb-0 text-gray-800">Manage Customers</h1>
        </div>

        <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Customer Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['total']; ?></h4>
                        <p class="mb-0">Total Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card active text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['active']; ?></h4>
                        <p class="mb-0">Active Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card inactive text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['inactive']; ?></h4>
                        <p class="mb-0">Inactive Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card with-orders text-center">
                    <div class="card-body">
                        <h4><?php echo $stats['with_orders']; ?></h4>
                        <p class="mb-0">With Orders</p>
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
                            <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Customers</label>
                        <input type="text" class="form-control" name="search" id="search" 
                               placeholder="Name, username, or email" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="manage_customers.php" class="btn btn-secondary">
                                <i class="fas fa-refresh"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Customers Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Customers List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="customersTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Last Order</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="customer-avatar me-2">
                                            <?php echo strtoupper(substr($customer['first_name'], 0, 1) . substr($customer['last_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($customer['name']); ?></strong>
                                            <br>
                                             <small class="text-muted"><?php echo htmlspecialchars($customer['email']); ?></small>

                                            <br>
                                            <?php echo strtoupper(substr($customer['name'], 0, 2)); ?>

                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo $customer['total_orders']; ?></span>
                                </td>
                                <td>
                                    <strong>₹<?php echo number_format($customer['total_spent'], 2); ?></strong>
                                </td>
                                <td>
                                    <?php if ($customer['last_order_date']): ?>
                                        <?php echo date('M d, Y', strtotime($customer['last_order_date'])); ?>
                                    <?php else: ?>
                                        <small class="text-muted">No orders</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm status-update" 
                                            data-user-id="<?php echo $customer['id']; ?>" 
                                            style="width: auto;">
                                        <option value="active" <?php echo $customer['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $customer['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-info view-customer" data-customer-id="<?php echo $customer['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning reset-password" data-customer-id="<?php echo $customer['id']; ?>">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-customer" data-customer-id="<?php echo $customer['id']; ?>">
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

    <!-- Customer Details Modal -->
    <div class="modal fade" id="customerModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Customer Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="customerDetailsContent">
                    <!-- Customer details will be loaded here -->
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
            $('#customersTable').DataTable({
                "pageLength": 25,
                "order": [[ 7, "desc" ]],
                "columnDefs": [
                    { "orderable": false, "targets": [8] }
                ]
            });

            // Update customer status
            $('.status-update').change(function() {
                const userId = $(this).data('user-id');
                const status = $(this).val();
                
                if (confirm('Are you sure you want to update the customer status?')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="update_status">' +
                        '<input type="hidden" name="user_id" value="' + userId + '">' +
                        '<input type="hidden" name="status" value="' + status + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });

            // View customer details
            $('.view-customer').click(function() {
                const customerId = $(this).data('customer-id');
                
                // Load customer details via AJAX
                $.get('get_customer_details.php?id=' + customerId, function(data) {
                    $('#customerDetailsContent').html(data);
                    $('#customerModal').modal('show');
                }).fail(function() {
                    alert('Failed to load customer details');
                });
            });

            // Reset password
            $('.reset-password').click(function() {
                const customerId = $(this).data('customer-id');
                
                if (confirm('Are you sure you want to reset the password for this customer? New password will be: password123')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="reset_password">' +
                        '<input type="hidden" name="user_id" value="' + customerId + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });

            // Delete customer
            $('.delete-customer').click(function() {
                const customerId = $(this).data('customer-id');
                
                if (confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
                    const form = $('<form method="POST">' +
                        '<input type="hidden" name="action" value="delete_customer">' +
                        '<input type="hidden" name="user_id" value="' + customerId + '">' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
