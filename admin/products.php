<?php
include '../includes/auth.php';
requireAdmin();
include '../includes/db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: products.php');
    exit;
}

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products Management - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container { max-width: 1200px; margin: 50px auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .admin-header h1 { color: #8B7355; }
        .admin-nav { background: white; padding: 15px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .admin-nav a { margin-right: 20px; color: #8B7355; text-decoration: none; font-weight: 500; }
        .btn-add { background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; }
        .products-table { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f8f9fa; padding: 12px; text-align: left; color: #555; }
        table td { padding: 12px; border-bottom: 1px solid #eee; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .btn-edit { background: #007bff; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Products Management</h1>
            <div>
                <a href="../index.php">View Site</a> |
                <a href="../logout.php">Logout</a>
            </div>
        </div>
        
        <div class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="products.php"><i class="fas fa-box"></i> Products</a>
            <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
        </div>
        
        <div class="products-table">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: #8B7355; margin: 0;">All Products</h2>
                <a href="product_form.php" class="btn-add"><i class="fas fa-plus"></i> Add New Product</a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price (Rs.)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><img src="../<?php echo htmlspecialchars($product['image']); ?>" class="product-img"></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo substr(htmlspecialchars($product['description']), 0, 50) . '...'; ?></td>
                        <td>Rs. <?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <a href="product_form.php?id=<?php echo $product['id']; ?>" class="btn-edit">Edit</a>
                            <a href="?delete=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
