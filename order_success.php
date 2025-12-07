<?php
session_start();
include 'includes/header.php';
include 'includes/db.php';

if (!isset($_SESSION['order_placed']) || !isset($_SESSION['order_id'])) {
    header('Location: shop.php');
    exit;
}

$order_id = $_SESSION['order_id'];
unset($_SESSION['order_placed']);

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
?>

<style>
.success-container {
    max-width: 600px;
    margin: 100px auto;
    padding: 40px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    text-align: center;
}
.success-icon {
    font-size: 80px;
    color: #28a745;
    margin-bottom: 20px;
}
.success-container h1 {
    color: #8B7355;
    margin-bottom: 10px;
}
.order-number {
    color: #666;
    margin-bottom: 30px;
}
.success-message {
    color: #555;
    line-height: 1.8;
    margin-bottom: 30px;
}
.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}
.btn {
    padding: 12px 30px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 16px;
}
.btn-primary {
    background: #8B7355;
    color: white;
}
.btn-primary:hover {
    background: #6d5a44;
}
.btn-secondary {
    background: #f0f0f0;
    color: #333;
}
.btn-secondary:hover {
    background: #e0e0e0;
}
</style>

<div class="success-container">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h1>Order Placed Successfully!</h1>
    <p class="order-number">Order #<?php echo $order_id; ?></p>
    
    <div class="success-message">
        <p>Thank you for your order! We have received your order and will process it shortly.</p>
        <p>Order Total: <strong>Rs. <?php echo number_format($order['total_amount'], 2); ?></strong></p>
        <p>A confirmation has been sent to <strong><?php echo htmlspecialchars($order['customer_email']); ?></strong></p>
    </div>
    
    <div class="action-buttons">
        <a href="customer/orders.php" class="btn btn-primary">View My Orders</a>
        <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
