<?php
include '../includes/auth.php';
requireCustomer();
include '../includes/db.php';

$user_id = getUserId();

// Get all orders for this customer
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Aura by Kiyara</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .customer-container { max-width: 1000px; margin: 50px auto; padding: 20px; }
        .customer-nav { background: white; padding: 15px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .customer-nav a { margin-right: 20px; color: #8B7355; text-decoration: none; font-weight: 500; }
        .orders-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .order-card { background: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #8B7355; }
        .order-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .order-id { font-size: 18px; font-weight: bold; color: #8B7355; }
        .order-date { color: #666; }
        .order-details { margin-bottom: 10px; }
        .order-details p { margin: 5px 0; color: #555; }
        .status-badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .order-total { font-size: 20px; font-weight: bold; color: #8B7355; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="customer-container">
        <h1 style="color: #8B7355; margin-bottom: 20px;">My Orders</h1>
        
        <div class="customer-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="orders.php"><i class="fas fa-shopping-cart"></i> My Orders</a>
            <a href="../shop.php"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <div class="orders-section">
            <h2 style="color: #8B7355; margin-bottom: 20px;">All Orders (<?php echo count($orders); ?>)</h2>
            
            <?php if (empty($orders)): ?>
                <p style="text-align: center; color: #666; padding: 40px;">
                    You haven't placed any orders yet.<br>
                    <a href="../shop.php" style="color: #8B7355; font-weight: bold;">Start shopping now!</a>
                </p>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Order #<?php echo $order['id']; ?></span>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        <span class="order-date"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    
                    <div class="order-details">
                        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                        <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
                    </div>
                    
                    <div class="order-total">
                        Total: Rs. <?php echo number_format($order['total_amount'], 2); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
