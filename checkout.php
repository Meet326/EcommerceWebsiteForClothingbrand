<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login to checkout");
}

$user_id = $_SESSION['user_id'];

// Calculate total amount
$total_sql = "SELECT SUM(p.price * c.quantity) AS total
              FROM cart c
              JOIN products p ON c.product_id = p.id
              WHERE c.user_id = ?";
$stmt = $conn->prepare($total_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_result = $stmt->get_result()->fetch_assoc();
$total = $total_result['total'] ?? 0;

// 🔹 Get user email
$user_sql = "SELECT email FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result()->fetch_assoc();
$user_email = $user_result['email'] ?? '';

// 🔹 Get product names (combine multiple into one string)
$product_sql = "SELECT p.name 
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
$stmt = $conn->prepare($product_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$product_names = [];
while ($row = $result->fetch_assoc()) {
    $product_names[] = $row['name'];
}
$product_list = implode(", ", $product_names); // e.g. "Shirt, Jeans, Shoes"

// 🔹 Insert into orders (now also saves email + product_name)
$order_number = 'ORD' . date("YmdHis") . rand(1000,9999);
$order_sql = "INSERT INTO orders (order_number, user_id, email, product_name, total_amount) 
              VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("sissd", $order_number, $user_id, $user_email, $product_list, $total);
$stmt->execute();
$order_id = $stmt->insert_id;


// Insert order items
$items_sql = "SELECT product_id, quantity FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($items_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$items = $stmt->get_result();

while ($item = $items->fetch_assoc()) {
    $oi_sql = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt_oi = $conn->prepare($oi_sql);
    $stmt_oi->bind_param("iii", $order_id, $item['product_id'], $item['quantity']);
    $stmt_oi->execute();
}

// Clear cart after checkout
$delete_sql = "DELETE FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($delete_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

// Redirect to invoice instead of success message
header("Location: invoice.php?order_id=" . $order_id);
exit();


?>
