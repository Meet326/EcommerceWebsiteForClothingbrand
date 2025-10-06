<?php
include '../config/database.php';

echo "<h2>Database Structure Check</h2>";

try {
    // Get table structure
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Current 'products' table structure:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "<td>{$column['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if problematic columns exist
    $missing_columns = [];
    $required_columns = ['size', 'color', 'gender'];
    
    $existing_columns = array_column($columns, 'Field');
    
    foreach ($required_columns as $required_col) {
        if (!in_array($required_col, $existing_columns)) {
            $missing_columns[] = $required_col;
        }
    }
    
    if (!empty($missing_columns)) {
        echo "<h3 style='color: red;'>Missing columns:</h3>";
        echo "<ul>";
        foreach ($missing_columns as $col) {
            echo "<li>{$col}</li>";
        }
        echo "</ul>";
        
        echo "<h3>SQL to add missing columns:</h3>";
        echo "<pre>";
        foreach ($missing_columns as $col) {
            switch ($col) {
                case 'size':
                    echo "ALTER TABLE products ADD COLUMN size VARCHAR(10);\n";
                    break;
                case 'color':
                    echo "ALTER TABLE products ADD COLUMN color VARCHAR(50);\n";
                    break;
                case 'gender':
                    echo "ALTER TABLE products ADD COLUMN gender ENUM('men', 'women', 'unisex');\n";
                    break;
            }
        }
        echo "</pre>";
    } else {
        echo "<h3 style='color: green;'>All required columns exist!</h3>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
