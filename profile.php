<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: auth.html");
    exit;
}

$email = $_SESSION['email'];

// Connect to database
$conn = new mysqli("localhost", "root", "", "clothing_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user details
$sql = "SELECT name, email, phone, address FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f7f7f7;
      margin: 0;
      padding: 40px;
    }

    .profile-container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
      margin-top: 0;
      text-align: center;
    }

    .profile-info {
      margin-top: 20px;
    }

    .profile-info label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
    }

    .profile-info span {
      display: block;
      margin-top: 5px;
      color: #333;
    }

    .logout-link {
      display: block;
      margin-top: 30px;
      text-align: center;
    }

    .logout-link a {
      color: red;
      font-weight: bold;
      text-decoration: none;
    }

    .logout-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="profile-container">
    <h2>My Profile</h2>

    <div class="profile-info">
      <label>Name:</label>
      <span><?php echo htmlspecialchars($user['name']); ?></span>

      <label>Email:</label>
      <span><?php echo htmlspecialchars($user['email']); ?></span>

      <label>Phone:</label>
      <span><?php echo htmlspecialchars($user['phone']); ?></span>

      <label>Address:</label>
      <span><?php echo nl2br(htmlspecialchars($user['address'])); ?></span>
    </div>

    <div class="logout-link">
      <a href="logout.php">Logout</a>
    </div>
  </div>

</body>
</html>
