<?php
session_start();
include '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    exit('Unauthorized');
}

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    http_response_code(400);
    exit('Order ID required');
}

try {
    // Check if we have customers table or users table
    $table_query = $pdo->query("SHOW TABLES LIKE 'customers'");
    $has_customers_table = $table_query->rowCount() > 0;
    
    // Check if orders table has customer_id or user_id
    $columns_query = $pdo->query("SHOW COLUMNS FROM orders LIKE '%_id'");
    $columns = $columns_query->fetchAll(PDO::FETCH_COLUMN);
    $has_customer_id = in_array('customer_id', $columns);
    $has_user_id = in_array('user_id', $columns);
    
    // Get order details based on available schema
    if ($has_customer_id && $has_customers_table) {
        // Use customers table with customer_id
        $stmt = $pdo->prepare("
            SELECT o.*, 
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   c.email, c.first_name, c.last_name, c.phone, c.address, c.city, c.state, c.zip_code, c.country
            FROM orders o 
            JOIN customers c ON o.customer_id = c.id 
            WHERE o.id = ?
        ");
    } else {
        // Use users table with user_id (fallback)
        $stmt = $pdo->prepare("
            SELECT o.*, 
                   COALESCE(u.name, o.email, 'Unknown Customer') as customer_name,
                   COALESCE(u.email, o.email) as email, 
                   COALESCE(u.name, o.email) as first_name, 
                   '' as last_name, 
                   '' as phone, 
                   '' as address, 
                   '' as city, 
                   '' as state, 
                   '' as zip_code, 
                   '' as country
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = ?
        ");
    }
    
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        http_response_code(404);
        exit('Order not found');
    }

    // Get order items
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image_url, p.category
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();

    // Calculate totals
    $subtotal = 0;
    foreach ($order_items as $item) {
        $subtotal += $item['total'];
    }

    // Status badge classes
    $status_classes = [
        'pending' => 'bg-warning',
        'processing' => 'bg-info', 
        'shipped' => 'bg-primary',
        'delivered' => 'bg-success',
        'cancelled' => 'bg-danger',
        'completed' => 'bg-success'
    ];
    
    $status_class = $status_classes[$order['status']] ?? 'bg-secondary';

    ?>
    <div class="row">
        <div class="col-md-6">
            <h6><i class="fas fa-info-circle"></i> Order Information</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Order ID:</strong></td>
                    <td>#<?php echo $order['id']; ?></td>
                </tr>
                <tr>
                    <td><strong>Order Number:</strong></td>
                    <td><?php echo htmlspecialchars($order['order_number'] ?? 'ORD-' . $order['id']); ?></td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td><span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                </tr>
                <tr>
                    <td><strong>Payment Status:</strong></td>
                    <td><span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>"><?php echo ucfirst($order['payment_status'] ?? 'pending'); ?></span></td>
                </tr>
                <tr>
                    <td><strong>Payment Method:</strong></td>
                    <td><?php echo htmlspecialchars($order['payment_method'] ?? 'Not specified'); ?></td>
                </tr>
                <tr>
                    <td><strong>Order Date:</strong></td>
                    <td><?php echo date('M d, Y H:i A', strtotime($order['created_at'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Total Amount:</strong></td>
                    <td><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                </tr>
            </table>
        </div>
        
        <div class="col-md-6">
            <h6><i class="fas fa-user"></i> Customer Information</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Name:</strong></td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td><?php echo htmlspecialchars($order['email']); ?></td>
                </tr>
                <tr>
                    <td><strong>Phone:</strong></td>
                    <td><?php echo htmlspecialchars($order['phone'] ?? 'Not provided'); ?></td>
                </tr>
                <tr>
                    <td><strong>Address:</strong></td>
                    <td>
                        <?php 
                        $address_parts = [];
                        if ($order['address']) $address_parts[] = $order['address'];
                        if ($order['city']) $address_parts[] = $order['city'];
                        if ($order['state']) $address_parts[] = $order['state'];
                        if ($order['zip_code']) $address_parts[] = $order['zip_code'];
                        if ($order['country']) $address_parts[] = $order['country'];
                        
                        echo htmlspecialchars(implode(', ', $address_parts) ?: 'Not provided');
                        ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <hr>

    <h6><i class="fas fa-shopping-cart"></i> Order Items</h6>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <?php if ($item['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                 class="me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                            <div class="me-2 bg-light d-flex align-items-center justify-content-center" 
                                 style="width: 40px; height: 40px; border-radius: 4px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                            <?php endif; ?>
                            <div>
                                <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                            </div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($item['category'] ?? 'N/A'); ?></td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>₹<?php echo number_format($item['total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th>₹<?php echo number_format($order['total_amount'], 2); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <?php if ($order['notes']): ?>
    <hr>
    <h6><i class="fas fa-sticky-note"></i> Order Notes</h6>
    <div class="alert alert-info">
        <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
    </div>
    <?php endif; ?>

    <?php if ($order['shipping_address'] && $order['shipping_address'] != $order['billing_address']): ?>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <h6><i class="fas fa-shipping-fast"></i> Shipping Address</h6>
            <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
        </div>
        <?php if ($order['billing_address']): ?>
        <div class="col-md-6">
            <h6><i class="fas fa-file-invoice"></i> Billing Address</h6>
            <p><?php echo nl2br(htmlspecialchars($order['billing_address'])); ?></p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php
} catch (PDOException $e) {
    http_response_code(500);
    echo '<div class="alert alert-danger">Error loading order details: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
