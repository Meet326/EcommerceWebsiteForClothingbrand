<?php
// Start session
session_start();

// Database configuration
$host = "localhost";
$username = "root";
$password_db = "";
$database = "clothing_store";
$port = 3306; // Use consistent port with Login.php

// Connect to database
$conn = new mysqli($host, $username, $password_db, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    
    // Validate input
    if (empty($email) || empty($password) || empty($confirm)) {
        echo "Please fill in all fields. <a href='login.html'>Try again</a>";
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format. <a href='login.html'>Try again</a>";
        exit;
    }
    
    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters long. <a href='login.html'>Try again</a>";
        exit;
    }
    
    if ($password !== $confirm) {
        echo "Passwords do not match. <a href='login.html'>Try again</a>";
        exit;
    }
    
    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    
    if ($check_stmt) {
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            echo "Email already exists. <a href='login.html'>Try again</a>";
            exit;
        }
        
        $check_stmt->close();
    }
    
    // Hash password (using MD5 for compatibility with existing login system)
    $hashed = md5($password);
    
    // Insert new user using prepared statement
    $sql = "INSERT INTO users (email, password, created_at) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("ss", $email, $hashed);
        
        if ($stmt->execute()) {
            echo "Account created successfully. <a href='login.html'>Login Now</a>";
        } else {
            echo "Error creating account. Please try again. <a href='login.html'>Try again</a>";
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
