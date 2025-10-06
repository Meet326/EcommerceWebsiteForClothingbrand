<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothing_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Log the logout if user was logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (!$conn->connect_error && isset($_SESSION['admin_id'])) {
        $log_stmt = $conn->prepare("INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status) VALUES (?, ?, ?, 'logout')");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $admin_id = $_SESSION['admin_id'];
        $log_stmt->bind_param("iss", $admin_id, $ip_address, $user_agent);
        $log_stmt->execute();
        $log_stmt->close();
    }
}

// Destroy all session data
$_SESSION = array();

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Delete remember me cookie if it exists
if (isset($_COOKIE['admin_remember'])) {
    setcookie('admin_remember', '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Close database connection
if ($conn) {
    $conn->close();
}

// Redirect to login page
header("Location: admin_login.php");
exit();
?>
