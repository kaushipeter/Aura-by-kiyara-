<?php
include 'includes/db.php';

$email = 'kaushi.peter@icloud.com';
$password = 'Customer@123';

echo "<h2>Testing Customer Login</h2>";

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    echo "<p>User found in database:</p>";
    echo "<ul>";
    echo "<li>Email: " . htmlspecialchars($user['email']) . "</li>";
    echo "<li>Name: " . htmlspecialchars($user['name']) . "</li>";
    echo "<li>Role: " . $user['role'] . "</li>";
    echo "</ul>";
    
    echo "<p>Testing password verification:</p>";
    if (password_verify($password, $user['password'])) {
        echo "<p style='color: green; font-weight: bold;'>✓ Password is CORRECT!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>✗ Password is INCORRECT!</p>";
        echo "<p>Stored hash: " . substr($user['password'], 0, 50) . "...</p>";
        echo "<p>Testing password: $password</p>";
    }
} else {
    echo "<p style='color: red;'>User not found!</p>";
}
?>
