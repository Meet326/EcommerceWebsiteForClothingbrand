<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clothing_store");

$order_id = $_POST['orders_id'];
$status = $_POST['status'];

$sql = "UPDATE orders SET status='$status' WHERE id=$order_id";
$conn->query($sql);

header("Location: orders.php");
exit;
?>
