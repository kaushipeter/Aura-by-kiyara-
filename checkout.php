<?php
include 'includes/auth.php';
include 'includes/header.php';
include 'includes/db.php';

requireLogin();

$user_id = getUserId();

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
$grand_total = 0;
foreach ($cart_items as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<style>
.checkout-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}
.checkout-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.checkout-form h2 {
    color: #8B7355;
    margin-bottom: 20px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    color: #555;
    font-weight: 500;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}
.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #8B7355;
}
.order-summary {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}
.order-summary h2 {
    color: #8B7355;
    margin-bottom: 20px;
}
.order-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.order-total {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    font-size: 18px;
    font-weight: bold;
    color: #8B7355;
    border-top: 2px solid #8B7355;
    margin-top: 10px;
}
.submit-btn {
    width: 100%;
    padding: 15px;
    background: #8B7355;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 20px;
}
.submit-btn:hover {
    background: #6d5a44;
}
@media (max-width: 768px) {
    .checkout-container {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="checkout-container">
    <div class="checkout-form">
        <h2>Checkout Details</h2>
        <form method="POST" action="process_order.php">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required placeholder="+94XXXXXXXXX">
            </div>
            
            <div class="form-group">
                <label for="address">Delivery Address *</label>
                <textarea id="address" name="address" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Place Order</button>
        </form>
    </div>
    
    <div class="order-summary">
        <h2>Order Summary</h2>
        <?php foreach ($cart_items as $item): ?>
            <div class="order-item">
                <div>
                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                    <small>Quantity: <?php echo $item['quantity']; ?></small>
                </div>
                <div>Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
            </div>
        <?php endforeach; ?>
        
        <div class="order-total">
            <span>Total</span>
            <span>Rs. <?php echo number_format($grand_total, 2); ?></span>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
