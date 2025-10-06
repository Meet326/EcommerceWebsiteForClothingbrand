<?php
session_start();
include 'db.php'; // uses $conn (mysqli)

// --- sanity checks ---
if (!isset($_GET['order_id'])) {
    die("Order ID is missing!");
}
$order_id = (int)$_GET['order_id'];

// --- fetch order + customer name ---
$order_sql = "SELECT o.*, u.name AS customer_name, u.email
              FROM orders o
              JOIN users u ON o.user_id = u.id
              WHERE o.id = ?";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_res = $stmt->get_result();
$order = $order_res ? $order_res->fetch_assoc() : null;

if (!$order) {
    die("Order not found or you are not authorized to view this invoice.");
}

$order_number = $order['order_number'] ?? $order_id;
$order_date   = !empty($order['created_at'])
                ? date("d-m-Y H:i:s", strtotime($order['created_at']))
                : date("d-m-Y H:i:s");
$customer_name = !empty($order['customer_name']) ? $order['customer_name'] : 'Customer';

// --- fetch order items (build an array) ---
$items_sql = "SELECT p.name, oi.quantity, p.price
              FROM order_items oi
              JOIN products p ON p.id = oi.product_id
              WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$items_data = [];
// Use get_result if available
if (method_exists($stmt, 'get_result')) {
    $res = $stmt->get_result();
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $items_data[] = $row;
        }
    }
} else {
    // Fallback if mysqlnd isn't installed
    $stmt->bind_result($pname, $qty, $price);
    while ($stmt->fetch()) {
        $items_data[] = ['name' => $pname, 'quantity' => $qty, 'price' => $price];
    }
}

// --- compute total ---
$total = 0;
foreach ($items_data as $it) {
    $total += $it['quantity'] * $it['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Invoice</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; padding: 20px; }
    .invoice { max-width: 700px; margin: auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .header img { max-width: 120px; }
    h1 { color: #333; }
    .info { margin-bottom: 20px; }
    .info p { margin: 5px 0; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
    th { background-color: #007BFF; color: #fff; }
    td { background-color: #f9f9f9; }
    .total { font-weight: bold; background-color: #007BFF; color: #fff; }
    .print-btn { background-color: #28a745; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px; }
    .print-btn:hover { background-color: #218838; }
</style>
</head>
<body>
<div class="invoice">
    <div class="header">
        <img src="img/logo.png" alt="Company Logo">
        <h1>Invoice</h1>
    </div>
    <div class="info">
        <p><strong>Order #:</strong> <?= htmlspecialchars($order_number) ?></p>
        <p><strong>Order Date:</strong> <?= htmlspecialchars($order_date) ?></p>
        <p><strong>Customer:</strong> <?= htmlspecialchars($customer_name) ?></p>
    </div>

    <table>
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price (₹)</th>
            <th>Subtotal (₹)</th>
        </tr>
        <?php if (count($items_data) === 0): ?>
            <tr><td colspan="4">No items found for this order.</td></tr>
        <?php else: ?>
            <?php foreach ($items_data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= (int)$row['quantity'] ?></td>
                    <td><?= number_format((float)$row['price'], 2) ?></td>
                    <td><?= number_format($row['quantity'] * $row['price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" class="total">Total</td>
                <td class="total"><?= number_format($total, 2) ?></td>
            </tr>
        <?php endif; ?>
    </table>
    <p style="text-align:center;">Thank you for your order!</p>
    <div style="text-align:center;">
        <a href="#" onclick="window.print()" class="print-btn">Print Invoice</a>
    </div>
</div>
</body>
</html>
