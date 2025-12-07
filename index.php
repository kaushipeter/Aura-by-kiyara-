<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="hero">
    <div class="hero-content">
        <h1>Essence of Elegance</h1>
        <p>Discover our exclusive collection of hand-crafted perfumes.</p>
        <a href="shop.php" class="btn">Shop Collection</a>
    </div>
</div>

<div class="container">
    <h2 class="section-title">Featured Collections</h2>
    <div class="products-grid">
        <?php
        // Fetch 3 random products for the homepage
        try {
            $stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 3");
            while ($row = $stmt->fetch()) {
                ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image">
                    <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-price">Rs. <?php echo number_format($row['price'], 2); ?></p>
                    <div class="product-actions">
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">View Details</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <button onclick="addToCart(<?php echo $row['id']; ?>)" class="btn btn-primary">Add to Cart</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Login to Buy</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
        } catch (PDOException $e) {
            echo "<p>Unable to load products. Please check database connection.</p>";
        }
        ?>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch('cart_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add&product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Product added to cart successfully!');
            location.reload();
        } else {
            alert('Failed to add product to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>

<style>
.product-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}
.product-actions .btn {
    flex: 1;
    text-align: center;
    padding: 10px;
    font-size: 14px;
}
.btn-primary {
    background: #8B7355;
    color: white;
    border: none;
    cursor: pointer;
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

<?php include 'includes/footer.php'; ?>
