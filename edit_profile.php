<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: auth.html");
    exit;
}

$email = $_SESSION['email'];
$conn = new mysqli("localhost", "root", "", "clothing_store");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, address=? WHERE email=?");
    $stmt->bind_param("ssss", $name, $phone, $address, $email);
    $stmt->execute();
    $stmt->close();

    header("Location: profile.php");
    exit;
}

// Fetch user data
$stmt = $conn->prepare("SELECT name, phone, address FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f7f7f7; padding: 40px; }
    .container { max-width: 500px; background: white; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input, textarea { width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc; }
    button { margin-top: 20px; padding: 10px; width: 100%; background: #111; color: white; border: none; border-radius: 6px; cursor: pointer; }
    button:hover { background: #333; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Profile</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

      <label>Phone</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

      <label>Address</label>
      <textarea name="address" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>

      <button type="submit">Save Changes</button>
    </form>
  </div>
</body>
</html>
