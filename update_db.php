<?php
include 'includes/db.php';

try {
    // First, clear existing products
    $pdo->exec("DELETE FROM products");
    
    // Insert new products with local image paths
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
    
    echo "Database updated successfully! Products have been updated with local images.";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
