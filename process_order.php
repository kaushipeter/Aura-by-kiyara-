<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

if (!$name || !$email || !$phone || !$address) {
    header('Location: checkout.php');
    exit;
}

try {
    // Get cart items
    $stmt = $pdo->prepare("
        SELECT c.id as cart_id, c.quantity, p.* 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();
    
    if (empty($cart_items)) {
        header('Location: cart.php');
        exit;
    }
    
    // Calculate total
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Create order
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total_amount, customer_name, customer_email, customer_phone, customer_address, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([$user_id, $total_amount, $name, $email, $phone, $address]);
    $order_id = $pdo->lastInsertId();
    
    // Create order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price) 
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($cart_items as $item) {
        $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
    }
    
    // Clear cart
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    
    // Commit transaction
    $pdo->commit();
    
    // Redirect to success page
    $_SESSION['order_placed'] = true;
    $_SESSION['order_id'] = $order_id;
    header('Location: order_success.php');
    exit;
    
} catch (PDOException $e) {
    $pdo->rollBack();
    die("Error processing order: " . $e->getMessage());
}
?>
