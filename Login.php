<?php
// Show errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Database configuration
$host = "localhost";
$username = "root";
$password_db = "";
$database = "clothing_store";
$port = 3306; // Use consistent port

// Connect to database
$conn = new mysqli($host, $username, $password_db, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    
    // Validate input
    if (empty($email) || empty($password)) {
        echo "Please fill in all fields. <a href='login.html'>Try again</a>";
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format. <a href='login.html'>Try again</a>";
        exit;
    }
    
    // Use prepared statement to prevent SQL injection
    $sql = "SELECT id, email, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Check password (using MD5 for compatibility with existing data)
            if (md5($password) === $user['password']) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['logged_in'] = true;
                
                // Redirect to dashboard or home page
                header("Location: index.php");
                exit;
            } else {
                echo "Invalid email or password. <a href='login.html'>Try again</a>";
            }
        } else {
            echo "Invalid email or password. <a href='login.html'>Try again</a>";
        }
        
        $stmt->close();
    } else {
        echo "Database error. Please try again later.";
    }
} else {
    // Redirect to login page if accessed directly
    header("Location: login.html");
    exit;
}

$conn->close();
?>
