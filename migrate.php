<?php
include 'includes/db.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Database Migration - Aura by Kiyara</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; margin-top: 0; }
        .success { color: green; padding: 10px; background: #d4edda; border-left: 4px solid green; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border-left: 4px solid red; margin: 10px 0; }
        .info { color: #0c5460; padding: 10px; background: #d1ecf1; border-left: 4px solid #0c5460; margin: 10px 0; }
    </style>
</head>
<body>
<div class='container'>
<h2>🔧 Aura by Kiyara - Database Migration</h2>";

try {
    // Drop and recreate users table to ensure correct schema
    echo "<div class='info'>Recreating users table...</div>";
    $pdo->exec("DROP TABLE IF EXISTS cart");
    $pdo->exec("DROP TABLE IF EXISTS order_items");
    $pdo->exec("DROP TABLE IF EXISTS orders");
    $pdo->exec("DROP TABLE IF EXISTS users");
    
    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'customer') DEFAULT 'customer',
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<div class='success'>✓ Users table created</div>";
    
    // Create cart table
    echo "<div class='info'>Creating cart table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "<div class='success'>✓ Cart table created</div>";
    
    // Create orders table
    echo "<div class='info'>Creating orders table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        total_amount DECIMAL(10, 2) NOT NULL,
        status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
        customer_name VARCHAR(100) NOT NULL,
        customer_email VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        customer_address TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )");
    echo "<div class='success'>✓ Orders table created</div>";
    
    // Create order_items table
    echo "<div class='info'>Creating order_items table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "<div class='success'>✓ Order items table created</div>";
    
    // Create contact_messages table
    echo "<div class='info'>Creating contact_messages table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<div class='success'>✓ Contact messages table created</div>";
    
    // Insert default admin user
    echo "<div class='info'>Creating default users...</div>";
    $adminEmail = 'thesheenapeter2006@gmail.com';
    $adminPassword = password_hash('Kaushi2006', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    if (!$stmt->fetch()) {
        $pdo->prepare("INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)")
            ->execute([$adminEmail, $adminPassword, 'Admin', 'admin']);
        echo "<div class='success'>✓ Admin user created (thesheenapeter2006@gmail.com / Kaushi2006)</div>";
    } else {
        echo "<div class='info'>ℹ Admin user already exists</div>";
    }
    
    // Insert default customer user
    $customerEmail = 'kaushi.peter@icloud.com';
    $customerPassword = password_hash('Customer@123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$customerEmail]);
    if (!$stmt->fetch()) {
        $pdo->prepare("INSERT INTO users (email, password, name, role, phone, address) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$customerEmail, $customerPassword, 'Customer', 'customer', '+94701528305', 'Sample Address, Kadawatha']);
        echo "<div class='success'>✓ Customer user created (kaushi.peter@icloud.com / Customer@123)</div>";
    } else {
        echo "<div class='info'>ℹ Customer user already exists</div>";
    }
    
    echo "<div class='success'><h3>🎉 Migration Complete!</h3>
    <p>Database has been successfully set up for Aura by Kiyara.</p>
    <p><strong>Admin Login:</strong><br>
    Email: thesheenapeter2006@gmail.com<br>
    Password: Kaushi2006</p>
    <p><strong>Customer Login:</strong><br>
    Email: kaushi.peter@icloud.com<br>
    Password: Customer@123</p>
    <p><a href='index.php'>Go to Home</a> | <a href='login.php'>Login</a></p>
    </div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>✗ Error: " . $e->getMessage() . "</div>";
}

echo "</div></body></html>";
?>
