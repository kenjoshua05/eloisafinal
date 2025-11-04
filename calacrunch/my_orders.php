<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: super-admin/login.php");
    exit;
}

require_once "db.php";

$user_id = $_SESSION['user_id'];

// Handle Cancel Order Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order_id'])) {
    $order_id = $_POST['cancel_order_id'];
    
    // Ensure the order belongs to this user and is still pending
    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$order_id, $user_id]);
    
    // Save a flash message
    $_SESSION['cancel_message'] = "Order #$order_id has been cancelled.";
    
    // Reload the page
    header("Location: my_orders.php");
    exit;
}

// Fetch user orders
$stmt = $pdo->prepare("
    SELECT o.*, p.name AS product_name, p.image AS product_image, p.price 
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="style2.css">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="orders-body">
    <div class="orders-container">
        <!-- Header Section -->
        <header class="orders-header">
            <div class="orders-header-content">
                <div class="orders-header-left">
                    <button class="orders-back-btn" onclick="history.back()">
                        <i data-lucide="chevron-left" class="orders-back-icon"></i>
                    </button>
                    <div class="orders-header-icon-wrapper">
                        <i data-lucide="package" class="orders-header-icon"></i>
                    </div>
                    <div class="orders-header-text">
                        <h1 class="orders-header-title">My Orders</h1>
                        <p class="orders-header-subtitle">Track and manage your purchases</p>
                    </div>
                </div>
                <div class="orders-header-right">
                    <div class="orders-badge">
                        <?php echo count($orders); ?> <?php echo count($orders) === 1 ? 'Order' : 'Orders'; ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Message -->
        <?php if (isset($_SESSION['cancel_message'])): ?>
            <div class="orders-alert orders-alert-success">
                <?php 
                    echo htmlspecialchars($_SESSION['cancel_message']);
                    unset($_SESSION['cancel_message']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Orders Content -->
        <main class="orders-main">
            <?php if (empty($orders)): ?>
                <div class="orders-empty-state">
                    <div class="orders-empty-icon">
                        <i data-lucide="shopping-bag" class="orders-empty-icon-svg"></i>
                    </div>
                    <div class="orders-empty-content">
                        <h3 class="orders-empty-title">No orders yet</h3>
                        <p class="orders-empty-description">When you place your first order, it will appear here. Start shopping to see your order history.</p>
                        <a href="products.php" class="orders-btn orders-btn-primary">
                            <i data-lucide="shopping-cart" class="orders-btn-icon"></i>
                            Start Shopping
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="orders-grid">
                    <?php foreach ($orders as $order): ?>
                        <div class="orders-card">
                            <!-- Card Header -->
                            <div class="orders-card-header">
                                <div class="orders-card-header-left">
                                    <div class="orders-order-id">
                                        <span class="orders-order-number">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
                                        <span class="orders-order-date">
                                            <i data-lucide="calendar" class="orders-date-icon"></i>
                                            <?php echo date("M d, Y", strtotime($order['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="orders-card-header-right">
                                    <div class="orders-status orders-status-<?php echo $order['status']; ?>">
                                        <div class="orders-status-indicator"></div>
                                        <span class="orders-status-text">
                                            <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Content -->
                            <div class="orders-card-content">
                                <div class="orders-product-section">
                                    <?php if (!empty($order['product_image'])): ?>
                                        <div class="orders-product-image-container">
                                            <img src="<?php echo htmlspecialchars($order['product_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($order['product_name']); ?>"
                                                 class="orders-product-image">
                                        </div>
                                    <?php endif; ?>

                                    <div class="orders-product-info">
                                        <h4 class="orders-product-name"><?php echo htmlspecialchars($order['product_name']); ?></h4>
                                        <div class="orders-product-details">
                                            <div class="orders-quantity">
                                                <i data-lucide="package" class="orders-detail-icon"></i>
                                                <span>Quantity: <?php echo $order['quantity']; ?></span>
                                            </div>
                                            <div class="orders-unit-price">
                                                <i data-lucide="tag" class="orders-detail-icon"></i>
                                                <span>₱<?php echo number_format($order['price'], 2); ?> each</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="orders-divider"></div>

                                <div class="orders-total-section">
                                    <div class="orders-total-row">
                                        <span class="orders-total-label">Total Amount</span>
                                        <span class="orders-total-value">₱<?php echo number_format($order['price'] * $order['quantity'], 2); ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="orders-card-footer">
                                <div class="orders-actions">
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            <input type="hidden" name="cancel_order_id" value="<?php echo $order['id']; ?>">
                                            <button type="submit" class="orders-btn orders-btn-destructive orders-btn-sm">
                                                <i data-lucide="x-circle" class="orders-btn-icon"></i>
                                                Cancel Order
                                            </button>
                                        </form>
                                    <?php elseif ($order['status'] === 'delivered'): ?>
                                        <button class="orders-btn orders-btn-secondary orders-btn-sm">
                                            <i data-lucide="repeat" class="orders-btn-icon"></i>
                                            Order Again
                                        </button>
                                    <?php elseif ($order['status'] === 'cancelled'): ?>
                                        <button class="orders-btn orders-btn-muted orders-btn-sm" disabled>
                                            <i data-lucide="slash" class="orders-btn-icon"></i>
                                            Cancelled
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        lucide.createIcons();

        // Hover effects
        document.querySelectorAll('.orders-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('orders-card-hover');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('orders-card-hover');
            });
        });

        // Ripple effect
        document.querySelectorAll('.orders-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const ripple = document.createElement('span');
                ripple.classList.add('orders-btn-ripple');
                btn.appendChild(ripple);
                setTimeout(() => ripple.remove(), 300);
            });
        });
    </script>

    <style>
        /* Optional success alert styling */
        .orders-alert-success {
            background: #e7f9ee;
            border-left: 4px solid #2ecc71;
            color: #2c662d;
            padding: 12px 16px;
            margin: 12px auto;
            border-radius: 8px;
            width: 90%;
            font-size: 14px;
        }
    </style>
</body>
</html>
