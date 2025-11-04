<?php 
session_start();
require_once "db.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pure Coconut Cookies - Natural & Delicious</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="super-admin/components/user-profile-modal.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="nav-container">
                <div class="logo">🥥Cala Crunch</div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#benefits">Benefits</a></li>
                    <li><a href="#ingredients">Ingredients</a></li>
                    <li><a href="#contact">Visit Store</a></li>
                    <li><a href="my_orders.php">My Orders</a></li>
                </ul>
                <div class="nav-controls">
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
                        <i class="fas fa-moon"></i>
                    </button>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php
                        $stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="user-profile" onclick="openUserModal()">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="super-admin/login.php" class="login-btn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php endif; ?>
                    
                    <div class="hamburger">
                        <img src="img/menu.png" alt="Menu">
                    </div>
                </div>
            </div>
        </div>
    </nav>
