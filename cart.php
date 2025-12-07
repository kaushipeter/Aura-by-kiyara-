<?php 
include 'includes/auth.php';
include 'includes/header.php';
include 'includes/db.php';

requireLogin();

$user_id = getUserId();

// Get cart items from database
$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, p.* 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();
?>

<style>
.cart-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}
.cart-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.cart-table th {
    background: #8B7355;
    color: white;
    padding: 15px;
    text-align: left;
}
.cart-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
}
.product-info {
    display: flex;
    align-items: center;
    gap: 15px;
}
.product-info img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}
.quantity-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 16px;
}
.quantity-btn:hover {
    background: #f0f0f0;
}
.quantity-display {
    min-width: 40px;
    text-align: center;
    font-weight: bold;
}
.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
}
.delete-btn:hover {
    background: #c82333;
}
.cart-summary {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: right;
}
.cart-summary h3 {
    color: #8B7355;
    margin-bottom: 20px;
}
.checkout-btn {
    background: #8B7355;
    color: white;
    padding: 15px 40px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.checkout-btn:hover {
    background: #6d5a44;
}
.empty-cart {
    text-align: center;
    padding: 100px 20px;
    color: #666;
}
.empty-cart a {
    color: #8B7355;
    text-decoration: none;
    font-weight: bold;
}
</style>

<div class="cart-container">
    <h2 class="section-title">Your Shopping Bag</h2>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-bag" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
            <p>Your cart is empty.</p>
            <p><a href="shop.php">Continue Shopping</a></p>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                foreach ($cart_items as $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $grand_total += $subtotal;
                ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                        </div>
                    </td>
                    <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                            <span class="quantity-display"><?php echo $item['quantity']; ?></span>
                            <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                        </div>
                    </td>
                    <td>Rs. <?php echo number_format($subtotal, 2); ?></td>
                    <td>
                        <button class="delete-btn" onclick="deleteItem(<?php echo $item['cart_id']; ?>)">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <h3>Grand Total: Rs. <?php echo number_format($grand_total, 2); ?></h3>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<script>
function updateQuantity(cartId, newQuantity) {
    if (newQuantity < 1) {
        if (confirm('Remove this item from cart?')) {
            deleteItem(cartId);
        }
        return;
    }
    
    fetch('cart_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=update&cart_id=' + cartId + '&quantity=' + newQuantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update quantity');
        }
    });
}

function deleteItem(cartId) {
    if (confirm('Are you sure you want to remove this item?')) {
        fetch('cart_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=delete&cart_id=' + cartId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to delete item');
            }
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
