<?php
session_start();
include '../config/database.php';

// Get all products and their image URLs
$products = $pdo->query("SELECT id, name, image_url FROM products ORDER BY id")->fetchAll();

echo "<h2>Product Images Debug</h2>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Image URL</th><th>Full Path</th><th>File Exists?</th></tr>";

foreach ($products as $product) {
    echo "<tr>";
    echo "<td>{$product['id']}</td>";
    echo "<td>{$product['name']}</td>";
    echo "<td>{$product['image_url']}</td>";
    
    $full_path = "../" . $product['image_url'];
    echo "<td>{$full_path}</td>";
    
    $file_exists = file_exists($full_path) ? "YES" : "NO";
    echo "<td>{$file_exists}</td>";
    
    echo "</tr>";
}

echo "</table>";

echo "<h3>Directory Contents:</h3>";
echo "<h4>../uploads/products/:</h4>";
$files = glob("../uploads/products/*");
if (empty($files)) {
    echo "No files found in uploads/products/";
} else {
    foreach ($files as $file) {
        echo basename($file) . "<br>";
    }
}
?>
