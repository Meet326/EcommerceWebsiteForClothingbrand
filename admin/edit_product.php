<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clothing_store");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $sql = "UPDATE products SET 
            name='$name', price='$price', category='$category', description='$description' 
            WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: products.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Edit Product</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Name:</label>
      <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Price:</label>
      <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Category:</label>
      <input type="text" name="category" class="form-control" value="<?= $product['category'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Description:</label>
      <textarea name="description" class="form-control"><?= $product['description'] ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Update Product</button>
    <a href="products.php" class="btn btn-secondary">Back</a>
  </form>
</body>
</html>
