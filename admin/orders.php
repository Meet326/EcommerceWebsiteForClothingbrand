<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clothing_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use this query. If your orders table does NOT have `created_at`, remove ORDER BY clause
$sql = "SELECT * FROM orders ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Order Management</h2>
  <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Order ID</th><th>User ID</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['user_id']) ?></td>
          <td>₹<?= htmlspecialchars($row['total_amount']) ?></td>
          <td><?= htmlspecialchars($row['status']) ?></td>
          <td><?= isset($row['created_at']) ? htmlspecialchars($row['created_at']) : 'N/A' ?></td>
          <td>
            <form method="POST" action="update_order_status.php" class="d-flex">
              <input type="hidden" name="order_id" value="<?= htmlspecialchars($row['id']) ?>">
              <select name="status" class="form-select me-2">
                <option <?= ($row['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option <?= ($row['status'] == 'Shipped') ? 'selected' : '' ?>>Shipped</option>
                <option <?= ($row['status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
              </select>
              <button type="submit" class="btn btn-success btn-sm">Update</button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</body>
</html>
