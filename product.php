<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo "<div class='container'><p>Product not found.</p></div>";
        include 'includes/footer.php';
        exit;
    }
} else {
    header('Location: shop.php');
    exit;
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1; // Default to 1 for simplicity

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    // Refresh to update cart count
    echo "<script>window.location.href='cart.php';</script>";
}
?>

<div class="container">
    <div class="product-detail">
        <div class="detail-image">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="detail-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="detail-price">$<?php echo number_format($product['price'], 2); ?></p>
            <p class="detail-desc"><?php echo htmlspecialchars($product['description']); ?></p>
            
            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
