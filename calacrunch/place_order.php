<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: super-admin/login.php");
    exit;
}

require_once "db.php";

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity = (int) $_POST['quantity'];
$address = $_POST['address'];
$lat = $_POST['latitude'];
$lng = $_POST['longitude'];

// Fetch product price and stocks
$stmt = $pdo->prepare("SELECT price, stocks FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}

// ✅ Check if enough stocks
if ($product['stocks'] < $quantity) {
    echo "<script>
        alert('Sorry, only {$product['stocks']} item(s) left in stock.');
        window.history.back();
    </script>";
    exit;
}

$total = $product['price'] * $quantity;

// ✅ Begin transaction to keep data consistent
$pdo->beginTransaction();

try {
    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders 
        (user_id, product_id, quantity, total_price, address, latitude, longitude, payment_method)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'cod')");
    $stmt->execute([$user_id, $product_id, $quantity, $total, $address, $lat, $lng]);

    // ✅ Decrease stocks
    $stmt = $pdo->prepare("UPDATE products SET stocks = stocks - ? WHERE id = ?");
    $stmt->execute([$quantity, $product_id]);

    // Commit changes
    $pdo->commit();

    header("Location: order_success.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error placing order: " . $e->getMessage());
}
?>
