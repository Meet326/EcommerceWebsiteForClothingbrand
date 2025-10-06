<?php
// Database Configuration for Admin Panel
// PDO-based database connection

// Database settings
$host = 'localhost';
$dbname = 'clothing_store';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

// Build DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// PDO options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Create PDO connection
    $pdo = new PDO($dsn, $username, $password, $options);
    
    // Set timezone
    $pdo->exec("SET time_zone = '+00:00'");
    
} catch (PDOException $e) {
    // Log error and display user-friendly message
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection failed. Please check your configuration.');
}

// Function to get database connection (for compatibility)
function getConnection() {
    global $pdo;
    return $pdo;
}
?>
