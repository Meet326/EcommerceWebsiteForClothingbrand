<?php
session_start();
include 'db.php'; // DB connection

if (!isset($_SESSION['user_id'])) {
    die("Please login to add products to your cart");
}

$user_id    = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity   = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // default = 1

// ✅ Fetch product details from products table
$product_sql = "SELECT name, price FROM products WHERE id = ?";
$stmt = $conn->prepare($product_sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product_result = $stmt->get_result();

if ($product_result->num_rows == 0) {
    die("Product not found.");
}

$product = $product_result->fetch_assoc();
$product_name  = $product['name'];
$product_price = $product['price'];

// ✅ Check if product already exists in cart
$check_sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // If exists, increase quantity
    $update_sql = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("iii", $quantity, $user_id, $product_id);
    $stmt->execute();
} else {
    // If not exists, insert new row with product details
    $insert_sql = "INSERT INTO cart (user_id, product_id, product_name, product_price, quantity) 
                   VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("iisdi", $user_id, $product_id, $product_name, $product_price, $quantity);
    $stmt->execute();
}

// ✅ Redirect to cart page
header("Location: cart.php");
exit();
?>
