<?php
include '../config/database.php';

echo "<h2>Database Schema Fix</h2>";

try {
    // Get current table structure
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll();
    $existing_columns = array_column($columns, 'Field');
    
    // Define required columns
    $required_columns = [
        'size' => "ALTER TABLE products ADD COLUMN size VARCHAR(10)",
        'color' => "ALTER TABLE products ADD COLUMN color VARCHAR(50)", 
        'gender' => "ALTER TABLE products ADD COLUMN gender ENUM('men', 'women', 'unisex')"
    ];
    
    $added_columns = [];
    $skipped_columns = [];
    
    foreach ($required_columns as $column_name => $sql) {
        if (!in_array($column_name, $existing_columns)) {
            try {
                $pdo->exec($sql);
                $added_columns[] = $column_name;
                echo "<p style='color: green;'>✓ Added column: {$column_name}</p>";
            } catch (PDOException $e) {
                echo "<p style='color: red;'>✗ Failed to add column {$column_name}: " . $e->getMessage() . "</p>";
            }
        } else {
            $skipped_columns[] = $column_name;
            echo "<p style='color: blue;'>- Column {$column_name} already exists</p>";
        }
    }
    
    echo "<h3>Summary:</h3>";
    echo "<p>Added columns: " . (empty($added_columns) ? "None" : implode(", ", $added_columns)) . "</p>";
    echo "<p>Skipped columns: " . (empty($skipped_columns) ? "None" : implode(", ", $skipped_columns)) . "</p>";
    
    if (!empty($added_columns)) {
        echo "<p style='color: green; font-weight: bold;'>Database schema updated successfully! You can now use the manage products page.</p>";
    } else {
        echo "<p style='color: blue; font-weight: bold;'>Database schema is already up to date.</p>";
    }
    
    // Show updated table structure
    echo "<h3>Updated table structure:</h3>";
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin-top: 10px;'>";
    echo "<tr style='background-color: #f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    foreach ($columns as $column) {
        $row_style = in_array($column['Field'], $added_columns) ? "background-color: #d4edda;" : "";
        echo "<tr style='{$row_style}'>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
}
?>
