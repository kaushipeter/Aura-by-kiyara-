<?php
// Database setup script
$host = 'localhost';
$user = 'root';
$pass = ''; // Try empty password first (XAMPP default)
$charset = 'utf8mb4';

echo "<h2>Database Setup</h2>";

// First, try to connect without specifying a database
try {
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<p style='color: green;'>✓ Connected to MySQL server</p>";
} catch (PDOException $e) {
    // Try with MAMP default password
    try {
        $pass = 'root';
        $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        echo "<p style='color: green;'>✓ Connected to MySQL server (using MAMP password)</p>";
        
        // Update db.php with correct password
        $dbPhpContent = file_get_contents('includes/db.php');
        $dbPhpContent = str_replace("\$pass = '';", "\$pass = 'root';", $dbPhpContent);
        file_put_contents('includes/db.php', $dbPhpContent);
        echo "<p style='color: blue;'>✓ Updated db.php with correct password</p>";
    } catch (PDOException $e) {
        die("<p style='color: red;'>✗ Failed to connect to MySQL: " . $e->getMessage() . "</p>");
    }
}

// Create database
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS scent_db");
    echo "<p style='color: green;'>✓ Database 'scent_db' created/verified</p>";
} catch (PDOException $e) {
    die("<p style='color: red;'>✗ Failed to create database: " . $e->getMessage() . "</p>");
}

// Connect to the scent_db database
try {
    $pdo->exec("USE scent_db");
    echo "<p style='color: green;'>✓ Using database 'scent_db'</p>";
} catch (PDOException $e) {
    die("<p style='color: red;'>✗ Failed to use database: " . $e->getMessage() . "</p>");
}

// Create products table
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color: green;'>✓ Table 'products' created/verified</p>";
} catch (PDOException $e) {
    die("<p style='color: red;'>✗ Failed to create products table: " . $e->getMessage() . "</p>");
}

// Create users table
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color: green;'>✓ Table 'users' created/verified</p>";
} catch (PDOException $e) {
    die("<p style='color: red;'>✗ Failed to create users table: " . $e->getMessage() . "</p>");
}

// Check if products exist
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$count = $stmt->fetchColumn();

if ($count == 0) {
    // Insert sample products
    try {
        $sql = "INSERT INTO products (name, description, price, image) VALUES
        ('Elysian Gold', 'A rich blend of amber and oud, capturing the essence of golden sunsets.', 250.00, 'assets/images/amberelle.jpg'),
        ('Midnight Velvet', 'Dark orchid and spices for the mysterious soul.', 180.00, 'assets/images/noir.jpg'),
        ('Rose Royale', 'The purest rose essence from the valleys of Bulgaria.', 320.00, 'assets/images/roselune.jpg'),
        ('Oceanic Breeze', 'Fresh citrus and sea salt, reminiscent of the Mediterranean coast.', 150.00, 'assets/images/mistara.jpg'),
        ('Saffrone', 'Exotic saffron and warm spices for a luxurious touch.', 210.00, 'assets/images/saffrone.jpg'),
        ('Velora', 'Soft velvet petals with a hint of vanilla.', 190.00, 'assets/images/velora.jpg'),
        ('Cedarlyn', 'Woody cedar notes with a fresh forest breeze.', 175.00, 'assets/images/cedarlyn.jpg'),
        ('Ivoria', 'Elegant white florals with a creamy musk base.', 230.00, 'assets/images/ivoria.jpg')";
        
        $pdo->exec($sql);
        echo "<p style='color: green;'>✓ Inserted 8 sample products</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠ Failed to insert products: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Database already contains $count products</p>";
}

echo "<hr>";
echo "<h3 style='color: green;'>Setup Complete!</h3>";
echo "<p><a href='index.php'>Go to Home Page</a> | <a href='shop.php'>Go to Shop</a></p>";
?>
