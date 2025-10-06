<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clothing_store");

$id = $_GET['id'];

$sql = "DELETE FROM products WHERE id=$id";
$conn->query($sql);

header("Location: products.php");
exit;
?>
