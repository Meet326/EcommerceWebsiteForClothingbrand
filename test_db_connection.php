<?php
// Test database connection script
// Access this file via: http://localhost/htdocs/ClothingEcommerceWebsite/test_db_connection.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "clothing_store";
$port = 3306;

echo "<p><strong>Testing connection with:</strong></p>";
echo "<ul>";
echo "<li>Host: $host</li>";
echo "<li>Username: $username</li>";
echo "<li>Database: $database</li>";
echo "<li>Port: $port</li>";
echo "</ul>";

// Test connection
$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    echo "<p style='color: red;'><strong>❌ Connection failed:</strong> " . $conn->connect_error . "</p>";
    echo "<p><strong>Common solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running</li>";
    echo "<li>Make sure MySQL service is started in XAMPP Control Panel</li>";
    echo "<li>Check if the database 'clothing_store' exists in phpMyAdmin</li>";
    echo "<li>Verify the port number (usually 3306)</li>";
    echo "</ul>";
} else {
    echo "<p style='color: green;'><strong>✅ Connection successful!</strong></p>";
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'><strong>✅ Users table exists!</strong></p>";
        
        // Check table structure
        $result = $conn->query("DESCRIBE users");
        if ($result) {
            echo "<p><strong>Users table structure:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['Field']}</td>";
                echo "<td>{$row['Type']}</td>";
                echo "<td>{$row['Null']}</td>";
                echo "<td>{$row['Key']}</td>";
                echo "<td>{$row['Default']}</td>";
                echo "<td>{$row['Extra']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Count users
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p><strong>Number of users in database:</strong> {$row['count']}</p>";
        }
        
    } else {
        echo "<p style='color: orange;'><strong>⚠️ Users table does not exist!</strong></p>";
        echo "<p>Please run the SQL script in 'create_users_table.sql' to create the users table.</p>";
    }
}

$conn->close();

echo "<hr>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>If connection failed, start XAMPP and make sure MySQL is running</li>";
echo "<li>If users table doesn't exist, run the SQL script in phpMyAdmin</li>";
echo "<li>Test login functionality at: <a href='login.html'>login.html</a></li>";
echo "</ol>";

echo "<p><strong>Test user credentials (if you ran the SQL script):</strong></p>";
echo "<ul>";
echo "<li>Email: test@example.com</li>";
echo "<li>Password: test123</li>";
echo "</ul>";

// Security note: This file should be removed in production
echo "<hr>";
echo "<p style='color: red; font-size: 12px;'><strong>Security Note:</strong> Remove this file in production environment!</p>";
?>
