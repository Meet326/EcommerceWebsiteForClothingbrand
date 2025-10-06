<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothing_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize_input($_POST["username"]);
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]) ? true : false;
    
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please fill in all fields.";
        header("Location: admin_login.php");
        exit();
    }
    
    // Fetch admin user
    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        // Plain-text password check
        if ($password === $row['password']) {
            // Password correct, start session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['admin_full_name'] = $row['username'];
            $_SESSION['admin_email'] = $row['username'];
            $_SESSION['login_time'] = time();

            // Remember Me cookie
            if ($remember) {
                $cookie_value = base64_encode($username . ':' . $row['id']);
                setcookie('admin_remember', $cookie_value, time() + (30 * 24 * 60 * 60), '/');
            }

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid username or password.";
        }
    } else {
        $_SESSION['login_error'] = "Invalid username or password.";
    }
    
    $stmt->close();
    header("Location: admin_login.php");
    exit();
}

// Check Remember Me cookie if not logged in
if (!isset($_SESSION['admin_logged_in']) && isset($_COOKIE['admin_remember'])) {
    $cookie_data = base64_decode($_COOKIE['admin_remember']);
    list($remembered_username, $remembered_id) = explode(':', $cookie_data);
    
    $stmt = $conn->prepare("SELECT id, username FROM admins WHERE id = ? AND username = ?");
    $stmt->bind_param("is", $remembered_id, $remembered_username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];
        $_SESSION['admin_full_name'] = $row['username'];
        $_SESSION['admin_email'] = $row['username'];
        $_SESSION['login_time'] = time();
        
        header("Location: admin_dashboard.php");
        exit();
    } else {
        setcookie('admin_remember', '', time() - 3600, '/');
    }
    $stmt->close();
}

$conn->close();

// If we reach here, redirect to login page
header("Location: admin_login.php");
exit();
?>
