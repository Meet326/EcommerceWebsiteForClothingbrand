<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothing_store";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Setting up Admin Database...</h2><br>";

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database '$dbname' created successfully or already exists<br>";
} else {
    echo "❌ Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db($dbname);

// Create admin_users table
$sql = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('super_admin', 'admin', 'manager') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Admin users table created successfully<br>";
} else {
    echo "❌ Error creating admin users table: " . $conn->error . "<br>";
}

// Create admin_login_logs table
$sql = "CREATE TABLE IF NOT EXISTS admin_login_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    login_status ENUM('success', 'failed', 'logout') NOT NULL,
    attempted_username VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Admin login logs table created successfully<br>";
} else {
    echo "❌ Error creating admin login logs table: " . $conn->error . "<br>";
}

// Create products table (if not exists)
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock_quantity INT DEFAULT 0,
    image_url VARCHAR(500),
    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Products table created successfully<br>";
} else {
    echo "❌ Error creating products table: " . $conn->error . "<br>";
}

// Create customers table (if not exists)
$sql = "CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    zip_code VARCHAR(10),
    country VARCHAR(50) DEFAULT 'USA',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Customers table created successfully<br>";
} else {
    echo "❌ Error creating customers table: " . $conn->error . "<br>";
}

// Create orders table (if not exists)
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'completed') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(50),
    shipping_address TEXT,
    billing_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Orders table created successfully<br>";
} else {
    echo "❌ Error creating orders table: " . $conn->error . "<br>";
}

// Create order_items table (if not exists)
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Order items table created successfully<br>";
} else {
    echo "❌ Error creating order items table: " . $conn->error . "<br>";
}

// Check if default admin user exists
$check_admin = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");

if ($check_admin->num_rows == 0) {
    // Insert default admin user
    $default_password = password_hash('admin123', PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO admin_users (username, password, full_name, email, role) 
            VALUES ('admin', '$default_password', 'System Administrator', 'admin@clothingstore.com', 'super_admin')";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Default admin user created successfully<br>";
        echo "<strong>Default Admin Credentials:</strong><br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
        echo "<strong>⚠️ Please change the default password after first login!</strong><br><br>";
    } else {
        echo "❌ Error creating default admin user: " . $conn->error . "<br>";
    }
} else {
    echo "✅ Admin user already exists<br>";
}

// Insert sample data if tables are empty
$check_products = $conn->query("SELECT COUNT(*) as count FROM products");
$product_count = $check_products->fetch_assoc()['count'];

if ($product_count == 0) {
    echo "<br><h3>Adding Sample Data...</h3>";
    
    // Insert sample products
    $sample_products = [
        ['Men\'s Classic T-Shirt', 'Comfortable cotton t-shirt for everyday wear', 19.99, 'T-Shirts', 50, 'https://example.com/tshirt.jpg'],
        ['Women\'s Denim Jacket', 'Stylish denim jacket perfect for casual outings', 79.99, 'Jackets', 25, 'https://example.com/jacket.jpg'],
        ['Men\'s Jeans', 'Classic fit jeans made from premium denim', 59.99, 'Jeans', 30, 'https://example.com/jeans.jpg'],
        ['Women\'s Summer Dress', 'Light and breezy summer dress', 45.99, 'Dresses', 20, 'https://example.com/dress.jpg'],
        ['Unisex Hoodie', 'Warm and comfortable hoodie for cold days', 39.99, 'Hoodies', 5, 'https://example.com/hoodie.jpg']
    ];
    
    foreach ($sample_products as $product) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, stock_quantity, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsss", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5]);
        
        if ($stmt->execute()) {
            echo "✅ Sample product '{$product[0]}' added<br>";
        } else {
            echo "❌ Error adding sample product: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
    
    // Insert sample customer
    $customer_password = password_hash('customer123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone, password, address, city, state, zip_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $fname = "John";
    $lname = "Doe";
    $email = "john.doe@example.com";
    $phone = "555-0123";
    $address = "123 Main St";
    $city = "Anytown";
    $state = "CA";
    $zip = "12345";
    
    $stmt->bind_param("sssssssss", $fname, $lname, $email, $phone, $customer_password, $address, $city, $state, $zip);
    
    if ($stmt->execute()) {
        echo "✅ Sample customer added<br>";
        
        // Get customer ID and add sample order
        $customer_id = $conn->insert_id;
        $order_number = "ORD-" . date("Y") . "-" . str_pad($customer_id, 6, "0", STR_PAD_LEFT);
        
        $order_stmt = $conn->prepare("INSERT INTO orders (order_number, customer_id, total_amount, status, payment_status, shipping_address) VALUES (?, ?, ?, ?, ?, ?)");
        $total = 79.98;
        $status = "completed";
        $payment_status = "paid";
        $shipping = "123 Main St, Anytown, CA 12345";
        
        $order_stmt->bind_param("sidss", $order_number, $customer_id, $total, $status, $payment_status, $shipping);
        
        if ($order_stmt->execute()) {
            echo "✅ Sample order added<br>";
        }
        $order_stmt->close();
    }
    $stmt->close();
}

echo "<br><h3>🎉 Database setup completed successfully!</h3>";
echo "<p><strong>You can now use the admin system:</strong></p>";
echo "<ul>";
echo "<li><a href='admin_login.php' target='_blank'>Admin Login Page</a></li>";
echo "<li>Default Username: <strong>admin</strong></li>";
echo "<li>Default Password: <strong>admin123</strong></li>";
echo "</ul>";

echo "<p><strong>⚠️ Important Security Notes:</strong></p>";
echo "<ul>";
echo "<li>Change the default admin password immediately after first login</li>";
echo "<li>Delete this setup file after running it</li>";
echo "<li>Configure your database with proper security settings</li>";
echo "</ul>";

$conn->close();
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h2, h3 {
    color: #333;
}
ul {
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
a {
    color: #667eea;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
