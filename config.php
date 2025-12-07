<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Configuration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #45a049;
        }
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
            margin-bottom: 20px;
        }
        .hint {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 Database Configuration</h2>
        
        <div class="info">
            <strong>MAMP Default Credentials:</strong><br>
            • Username: <code>root</code><br>
            • Password: <code>root</code> (most common)<br>
            • Or check MAMP preferences → MySQL tab
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $host = $_POST['host'] ?? 'localhost';
            $user = $_POST['user'] ?? 'root';
            $pass = $_POST['pass'] ?? '';
            $db = $_POST['db'] ?? 'scent_db';
            
            echo "<div class='message info'>Testing connection...</div>";
            
            // Try to connect without database first
            try {
                $pdo = new PDO("mysql:host=$host", $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                
                echo "<div class='message success'>✓ Successfully connected to MySQL!</div>";
                
                // Create database if it doesn't exist
                try {
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db");
                    echo "<div class='message success'>✓ Database '$db' created/verified</div>";
                    
                    // Use the database
                    $pdo->exec("USE $db");
                    
                    // Create tables
                    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        name VARCHAR(255) NOT NULL,
                        description TEXT,
                        price DECIMAL(10, 2) NOT NULL,
                        image VARCHAR(255),
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )");
                    
                    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(50) NOT NULL UNIQUE,
                        password VARCHAR(255) NOT NULL,
                        email VARCHAR(100) NOT NULL UNIQUE,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )");
                    
                    echo "<div class='message success'>✓ Tables created/verified</div>";
                    
                    // Check if products exist
                    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
                    $count = $stmt->fetchColumn();
                    
                    if ($count == 0) {
                        // Insert sample products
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
                        echo "<div class='message success'>✓ Inserted 8 sample products</div>";
                    } else {
                        echo "<div class='message success'>✓ Database already contains $count products</div>";
                    }
                    
                    // Update db.php with correct credentials
                    $dbPhpPath = 'includes/db.php';
                    $dbPhpContent = "<?php
\$host = '$host';
\$db   = '$db';
\$user = '$user';
\$pass = '$pass';
\$charset = 'utf8mb4';

\$dsn = \"mysql:host=\$host;dbname=\$db;charset=\$charset\";
\$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    \$pdo = new PDO(\$dsn, \$user, \$pass, \$options);
} catch (\\PDOException \$e) {
    die(\"Database Connection Failed: \" . \$e->getMessage() . \"<br><br>Please run <a href='config.php'>config.php</a> to configure the database.\");
}
?>\n";
                    
                    file_put_contents($dbPhpPath, $dbPhpContent);
                    echo "<div class='message success'>✓ Updated includes/db.php with your credentials</div>";
                    
                    echo "<div class='message success'><strong>🎉 Setup Complete!</strong><br><br>
                    <a href='index.php' style='color: #155724; font-weight: bold;'>Go to Home Page</a> | 
                    <a href='shop.php' style='color: #155724; font-weight: bold;'>Go to Shop</a></div>";
                    
                } catch (PDOException $e) {
                    echo "<div class='message error'>✗ Error setting up database: " . $e->getMessage() . "</div>";
                }
                
            } catch (PDOException $e) {
                echo "<div class='message error'>✗ Connection failed: " . $e->getMessage() . "</div>";
                echo "<div class='message info'>Please check your credentials and try again.</div>";
            }
        }
        ?>

        <form method="POST">
            <div class="form-group">
                <label for="host">Host:</label>
                <input type="text" id="host" name="host" value="localhost" required>
                <div class="hint">Usually 'localhost' for MAMP</div>
            </div>

            <div class="form-group">
                <label for="user">Username:</label>
                <input type="text" id="user" name="user" value="root" required>
                <div class="hint">Default MAMP username is 'root'</div>
            </div>

            <div class="form-group">
                <label for="pass">Password:</label>
                <input type="text" id="pass" name="pass" value="root" required>
                <div class="hint">Default MAMP password is 'root'. Check MAMP → Preferences → MySQL</div>
            </div>

            <div class="form-group">
                <label for="db">Database Name:</label>
                <input type="text" id="db" name="db" value="scent_db" required>
                <div class="hint">Name of your database</div>
            </div>

            <button type="submit">Test & Save Configuration</button>
        </form>
    </div>
</body>
</html>
