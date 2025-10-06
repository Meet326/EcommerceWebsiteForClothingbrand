<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: auth.html");
    exit;
}

$email = $_SESSION['email'];
$conn = new mysqli("localhost", "root", "", "clothing_store");

$stmt = $conn->prepare("SELECT product_name, order_date, total_amount FROM orders WHERE email=? ORDER BY order_date DESC");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f7f7f7; padding: 40px; }
    .container { max-width: 700px; background: white; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #111; color: white; }
  </style>
</head>
<body>
  <div class="container">
    <h2>My Orders</h2>
    <table>
      <tr>
        <th>Product</th>
        <th>Date</th>
        <th>Amount</th>
      </tr>
      <?php while ($order = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($order['product_name']); ?></td>
          <td><?php echo htmlspecialchars($order['order_date']); ?></td>
          <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
