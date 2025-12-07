<?php
include '../includes/auth.php';
requireAdmin();
include '../includes/db.php';

$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container { max-width: 1200px; margin: 50px auto; padding: 20px; }
        .admin-nav { background: white; padding: 15px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .admin-nav a { margin-right: 20px; color: #8B7355; text-decoration: none; font-weight: 500; }
        .messages-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .message-card { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #8B7355; }
        .message-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .message-email { color: #8B7355; font-weight: bold; }
        .message-date { color: #666; font-size: 14px; }
        .message-body { color: #333; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1 style="color: #8B7355; margin-bottom: 20px;">Contact Messages</h1>
        <div class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="products.php"><i class="fas fa-box"></i> Products</a>
            <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
        </div>
        <div class="messages-container">
            <h2 style="color: #8B7355; margin-bottom: 20px;">All Messages (<?php echo count($messages); ?>)</h2>
            <?php foreach ($messages as $msg): ?>
            <div class="message-card">
                <div class="message-header">
                    <span class="message-email"><?php echo htmlspecialchars($msg['email']); ?></span>
                    <span class="message-date"><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></span>
                </div>
                <div class="message-body"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
