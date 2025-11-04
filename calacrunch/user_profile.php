<?php
session_start();
require_once "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Prevent admin from accessing user profile
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
    header("Location: super-admin/dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle Cancel Order Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order_id'])) {
    $order_id = $_POST['cancel_order_id'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$order_id, $user_id]);
    
    $_SESSION['cancel_message'] = "Order #$order_id has been cancelled.";
    
    header("Location: user_profile.php?tab=orders");
    exit;
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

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

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'updated') $statusMessage = '✅ Profile updated successfully!';
    if ($_GET['status'] === 'error') $statusMessage = '⚠️ Error processing request.';
}

// Handle update form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $email, $hashedPassword, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $user_id]);
        }

        $_SESSION['user_name'] = $name;
        header("Location: user_profile.php?status=updated");
        exit;
    } catch (Exception $e) {
        header("Location: user_profile.php?status=error");
        exit;
    }
}

// Handle delete account
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    
    session_destroy();
    header("Location: index.php");
    exit;
}

// Get active tab
$activeTab = $_GET['tab'] ?? 'profile';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Cookie Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

    <link rel="stylesheet" href="style2.css">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }


        /* Tabs */
        .tabs-container {
            margin-bottom: 20px;
        }
        

        .tabs-list {
            display: inline-flex;
            background: rgba(212, 148, 79, 0.29);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 4px;
            gap: 4px;
        }

          .page-header {
               margin-bottom: 10px;
            }

        .tab-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: transparent;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 254, 254, 1);
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .tab-trigger:hover {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(60, 55, 55, 1);
        }

        .tab-trigger.active {
            background: var(--accent-gradient);
            color: rgba(255, 254, 254, 1);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Status Message */
        .status-message {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .status-message.success {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .status-message.error {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
        }

        /* Settings Grid */
        .settings-grid {
            display: grid;
            gap: 24px;
            margin-top: 24px;
        }

        /* Settings Card */
        .settings-card {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            overflow: hidden;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .settings-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .settings-card-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .settings-card-title {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .settings-card-title svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .settings-card-title h2 {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 4px 0;
        }

        .settings-card-title p {
            font-size: 14px;
            margin: 0;
        }

        /* Form Styles */
        .settings-card-form {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .form-input::placeholder {
             color: rgba(36, 34, 34, 0.8);
        }

        .form-input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .form-hint {
            font-size: 12px;
            margin-top: 6px;
        }

        .form-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 24px 0;
        }

        .settings-card-footer {
            padding: 16px 24px;
            background: rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: flex-end;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .btn-danger-outline {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-danger-outline:hover {
            background: rgba(239, 68, 68, 0.25);
            border-color: rgba(239, 68, 68, 0.6);
        }

        .btn-destructive {
            background: #ef4444;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-destructive:hover {
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Info Grid */
        .settings-info-grid {
            padding: 24px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .info-label {
            font-size: 12px;
            font-weight: 500;
            color: rgba(49, 46, 46, 1);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 14px;
            font-weight: 500;
        }

        .user-badge {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.4);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: #ffffff;
        }

        /* Danger Card */
        .danger-card {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.35);
            box-shadow: 0 8px 32px rgba(239, 68, 68, 0.15);
        }

        .danger-card .settings-card-header {
            background: rgba(239, 68, 68, 0.08);
            border-bottom: 1px solid rgba(239, 68, 68, 0.2);
        }

        .danger-card .settings-card-title svg,
        .danger-card .settings-card-title h2 {
            color: #201d1dff;
        }

        .danger-card .settings-card-title p {
            color: rgba(36, 34, 34, 0.8);
        }

        .danger-content {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            background: rgba(255, 255, 255, 0.05);
        }

        .danger-info h3 {
            font-size: 16px;
            font-weight: 600;
            color: #201d1dff;
            margin: 0 0 8px 0;
        }

        .danger-info p {
            font-size: 14px;
             color: rgba(36, 34, 34, 0.8);
            margin: 0;
            line-height: 1.6;
        }

       /* Orders Styles */
        .orders-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
        }

        .orders-empty-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .orders-empty-icon svg {
            width: 40px;
            height: 40px;
            stroke: rgba(24, 22, 22, 0.6);
        }

        .orders-empty-title {
            font-size: 24px;
            font-weight: 600;
            margin: 0 0 12px 0;
            color: #050505ff;
        }

        .orders-empty-description {
            font-size: 16px;
            color: rgba(40, 39, 39, 0.8);
            margin: 0 0 24px 0;
            max-width: 500px;
        }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        .orders-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 12px;
            overflow: hidden;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.12);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .orders-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.25);
        }

        .orders-card-header {
            padding: 16px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .orders-order-number {
            font-size: 15px;
            font-weight: 600;
            color: #201d1dff;
            letter-spacing: -0.01em;
        }

        .orders-order-date {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: rgba(36, 34, 34, 0.8);
            margin-top: 2px;
        }

        .orders-order-date svg {
            width: 12px;
            height: 12px;
            opacity: 0.6;
        }

        .orders-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .orders-status-indicator {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .orders-status-pending {
            background: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .orders-status-pending .orders-status-indicator {
            background: #fbbf24;
            box-shadow: 0 0 8px rgba(251, 191, 36, 0.5);
        }

        .orders-status-processing {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .orders-status-processing .orders-status-indicator {
            background: #60a5fa;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.5);
        }

        .orders-status-delivered {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .orders-status-delivered .orders-status-indicator {
            background: #34d399;
            box-shadow: 0 0 8px rgba(16, 185, 129, 0.5);
            animation: none;
        }

        .orders-status-cancelled {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .orders-status-cancelled .orders-status-indicator {
            background: #f87171;
            animation: none;
        }

        .orders-card-content {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .orders-product-section {
            display: flex;
            gap: 14px;
            margin-bottom: 14px;
        }

        .orders-product-image-container {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            border-radius: 8px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .orders-product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .orders-product-info {
            flex: 1;
            min-width: 0;
        }

        .orders-product-name {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 10px 0;
            color: #201d1dff;
            line-height: 1.4;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .orders-product-details {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .orders-quantity,
        .orders-unit-price {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: rgba(36, 34, 34, 0.8);
        }

        .orders-detail-icon {
            width: 14px;
            height: 14px;
            opacity: 0.5;
        }

        .orders-divider {
            height: 1px;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.15) 20%, 
                rgba(255, 255, 255, 0.15) 80%, 
                transparent
            );
            margin: 14px 0;
        }

        .orders-total-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .orders-total-label {
            font-size: 12px;
            font-weight: 500;
            color: #201d1dff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .orders-total-value {
            font-size: 18px;
            font-weight: 700;
            color: #201d1dff;
            letter-spacing: -0.02em;
        }

        .orders-card-footer {
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.03);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .orders-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .orders-actions form {
            margin: 0;
        }

        .orders-actions .btn {
            padding: 8px 14px;
            font-size: 13px;
        }

        /* Dialog Overlay */
        .dialog-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .dialog-overlay.show {
            display: flex;
        }

        .alert-dialog-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 16px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: dialogIn 0.2s ease;
        }

        @keyframes dialogIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

.alert-dialog-header {
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .alert-dialog-icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ef4444;
        }

        .alert-dialog-text {
            text-align: center;
            width: 100%;
        }

        .alert-dialog-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px 0;
        }

        .alert-dialog-description {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin: 0;
        }

        .alert-dialog-footer {
            padding: 16px 24px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-radius: 0 0 16px 16px;
        }

        .alert-dialog-footer .btn {
            min-width: 100px;
            justify-content: center;
        }

         @media (max-width: 768px) {
            .profile-container {
                padding: 20px 10px;
            }

            .page-header {
                height: auto;
            }

            .header-content {
                grid-template-columns: auto 1fr;
                gap: 12px;
            }

            .order-back-btn {
                font-size: 0.9rem;
                width: 36px;
                height: 36px;
            }

            .header-text {
                padding-left: 0;
            }

            .header-text h1 {
                font-size: 25px;
            }

            .header-text p {
                font-size: 12px;
            }

            .settings-info-grid {
                grid-template-columns: 1fr;
            }

            .danger-content {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-danger-outline {
                width: 100%;
                justify-content: center;
            }

            .settings-grid {
                margin-top: 0px;
             }

            .tabs-container {
            margin-bottom: 10px;
            }

            .tabs-list {
                margin-top: 20px;
                padding: 2px;       /* less padding around the tabs container */
                gap: 2px;           /* smaller gap between tabs */
            }

            .tab-trigger {
                padding: 6px 12px;  /* smaller tab buttons */
                font-size: 12px;    /* smaller text */
                gap: 4px;           /* less space between icon and text */
            }

            .orders-grid {
                grid-template-columns: 1fr;
            }

            /* Keep the same image size as desktop on mobile */
            .orders-product-section {
                flex-direction: row;
            }

            .orders-product-image-container {
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <!-- Page Header -->
       <div class="page-header">
            <div class="header-content">
                <button class="order-back-btn" onclick="window.location.href='index.php'">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="header-text">
                    <h1>Settings</h1>
                    <p>Manage your profile, orders, and preferences.</p>
                </div>
            </div>
        </div>

        <!-- Status Messages -->
        <?php if ($statusMessage): ?>
            <div class="status-message <?= strpos($statusMessage, '✅') !== false ? 'success' : 'error' ?>">
                <div class="status-icon">
                    <?php if (strpos($statusMessage, '✅') !== false): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22,4 12,14.01 9,11.01"/>
                        </svg>
                    <?php else: ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                            <path d="M12 9v4"/>
                            <path d="m12 17 .01 0"/>
                        </svg>
                    <?php endif; ?>
                </div>
                <span><?= htmlspecialchars($statusMessage) ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['cancel_message'])): ?>
            <div class="status-message success">
                <div class="status-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22,4 12,14.01 9,11.01"/>
                    </svg>
                </div>
                <span><?= htmlspecialchars($_SESSION['cancel_message']); unset($_SESSION['cancel_message']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="tabs-container">
            <div class="tabs-list">
                <a href="?tab=profile" class="tab-trigger <?= $activeTab === 'profile' ? 'active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    Profile
                </a>
                <a href="?tab=orders" class="tab-trigger <?= $activeTab === 'orders' ? 'active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                        <line x1="12" x2="12" y1="22.08" y2="12"/>
                    </svg>
                    Orders
                    <?php if (count($orders) > 0): ?>
                        <span style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 10px; font-size: 12px;"><?= count($orders) ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Profile Tab Content -->
        <div class="tab-content <?= $activeTab === 'profile' ? 'active' : '' ?>" id="profile-tab">
            <div class="settings-grid">
                <!-- Profile Information Card -->
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <div>
                                <h2>Profile Information</h2>
                                <p>Update your personal details and contact information.</p>
                            </div>
                        </div>
                    </div>
                    <form method="POST" class="settings-card-form">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                class="form-input" 
                                value="<?= htmlspecialchars($user['name']) ?>" 
                                required
                                placeholder="Enter your full name"
                            >
                            <p class="form-hint">Your name as it appears on your orders.</p>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="form-input" 
                                value="<?= htmlspecialchars($user['email']) ?>" 
                                required
                                placeholder="Enter your email address"
                            >
                            <p class="form-hint">We'll use this email for order confirmations and updates.</p>
                        </div>

                        <div class="form-divider"></div>

                        <div class="form-group">
                            <label for="password" class="form-label">New Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-input" 
                                placeholder="Leave blank to keep current password"
                                minlength="8"
                            >
                            <p class="form-hint">Password must be at least 8 characters. Leave blank to keep your current password.</p>
                        </div>

                        <div class="settings-card-footer">
                            <button type="submit" name="update" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Information Card -->
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 16v-4"/>
                                <path d="m12 8 .01 0"/>
                            </svg>
                            <div>
                                <h2>Account Information</h2>
                                <p>View your account details and membership info.</p>
                            </div>
                        </div>
                    </div>
                    <div class="settings-info-grid">
                        <div class="info-item">
                            <span class="info-label">Account ID</span>
                            <span class="info-value">#<?= $user['id'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Account Type</span>
                            <span class="info-value">
                                <span class="user-badge">Customer</span>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Member Since</span>
                            <span class="info-value"><?= date("M d, Y", strtotime($user['created_at'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Joined At</span>
                            <span class="info-value"><?= date("H:i", strtotime($user['created_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Danger Zone Card -->
                <div class="settings-card danger-card">
                    <div class="settings-card-header">
                        <div class="settings-card-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                <path d="M12 9v4"/>
                                <path d="m12 17 .01 0"/>
                            </svg>
                            <div>
                                <h2>Danger Zone</h2>
                                <p>Irreversible and destructive actions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="danger-content">
                        <div class="danger-info">
                            <h3>Delete Account</h3>
                            <p>Permanently delete your account and all associated data including order history. This action cannot be undone and you will be logged out immediately.</p>
                        </div>
                        <button type="button" onclick="openDeleteAlert()" class="btn btn-danger-outline">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 6h18"/>
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                <line x1="10" x2="10" y1="11" y2="17"/>
                                <line x1="14" x2="14" y1="11" y2="17"/>
                            </svg>
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Tab Content -->
        <div class="tab-content <?= $activeTab === 'orders' ? 'active' : '' ?>" id="orders-tab">
            <?php if (empty($orders)): ?>
                <div class="orders-empty-state">
                    <div class="orders-empty-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" x2="21" y1="6" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="orders-empty-content">
                        <h3 class="orders-empty-title">No orders yet</h3>
                        <p class="orders-empty-description">When you place your first order, it will appear here. Start shopping to see your order history.</p>
                        <a href="index.php" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="8" cy="21" r="1"/>
                                <circle cx="19" cy="21" r="1"/>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                            </svg>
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
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                <line x1="16" y1="2" x2="16" y2="6"/>
                                                <line x1="8" y1="2" x2="8" y2="6"/>
                                                <line x1="3" y1="10" x2="21" y2="10"/>
                                            </svg>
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
                                                <svg class="orders-detail-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                                    <line x1="12" x2="12" y1="22.08" y2="12"/>
                                                </svg>
                                                <span>Quantity: <?php echo $order['quantity']; ?></span>
                                            </div>
                                            <div class="orders-unit-price">
                                                <svg class="orders-detail-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 2 2 7l10 5 10-5-10-5z"/>
                                                    <path d="m2 17 10 5 10-5"/>
                                                    <path d="m2 12 10 5 10-5"/>
                                                </svg>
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
                                        <button type="button" class="btn btn-danger-outline" onclick="openCancelAlert(<?php echo $order['id']; ?>)">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="15" y1="9" x2="9" y2="15"/>
                                                <line x1="9" y1="9" x2="15" y2="15"/>
                                            </svg>
                                            Cancel Order
                                        </button>
                                    <?php elseif ($order['status'] === 'delivered'): ?>
                                    <?php elseif ($order['status'] === 'delivered'): ?>
                                        <a href="products.php" class="btn btn-outline">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="23 4 23 10 17 10"/>
                                                <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                                            </svg>
                                            Order Again
                                        </a>
                                    <?php elseif ($order['status'] === 'cancelled'): ?>
                                        <button class="btn btn-outline" disabled style="opacity: 0.5; cursor: not-allowed;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                                            </svg>
                                            Cancelled
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Delete Alert Dialog -->
    <div id="deleteAlertModal" class="dialog-overlay">
        <div class="alert-dialog-content">
            <div class="alert-dialog-header">
                <div class="alert-dialog-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 9V13M12 17.02L12.01 16.99M22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2C17.523 2 22 6.477 22 12Z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="alert-dialog-text">
                    <h2 class="alert-dialog-title">Are you absolutely sure?</h2>
                    <p class="alert-dialog-description">
                        This action cannot be undone. This will permanently delete your account, remove all your data including order history, and you will be logged out immediately.
                    </p>
                </div>
            </div>
            <div class="alert-dialog-footer">
                <button type="button" class="btn btn-outline" onclick="closeDeleteAlert()">Cancel</button>
                <button type="button" class="btn btn-destructive" onclick="confirmDelete()">Delete My Account</button>
            </div>
        </div>
    </div>

    <!-- Hidden form for actual deletion -->
    <form id="deleteAccountForm" method="POST" style="display: none;">
        <input type="hidden" name="delete" value="1">
    </form>


    <div id="cancelOrderModal" class="dialog-overlay">
    <div class="alert-dialog-content">
        <div class="alert-dialog-header">
            <div class="alert-dialog-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 9V13M12 17.02L12.01 16.99M22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2C17.523 2 22 6.477 22 12Z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="alert-dialog-text">
                <h2 class="alert-dialog-title">Cancel this order?</h2>
                <p class="alert-dialog-description">
                    Are you sure you want to cancel order <span id="cancelOrderNumber"></span>? This action cannot be undone and the order will be permanently cancelled.
                </p>
            </div>
        </div>
        <div class="alert-dialog-footer">
            <button type="button" class="btn btn-outline" onclick="closeCancelAlert()">Keep Order</button>
            <button type="button" class="btn btn-destructive" onclick="confirmCancelOrder()">Yes, Cancel Order</button>
        </div>
    </div>
</div>

<!-- Hidden form for order cancellation -->
    <form id="cancelOrderForm" method="POST" style="display: none;">
        <input type="hidden" name="cancel_order_id" id="cancelOrderIdInput" value="">
    </form>


<!-- Add these JavaScript functions in the <script> section -->
<script>
    // Delete Alert Functions (keep existing)
    function openDeleteAlert() {
        const modal = document.getElementById('deleteAlertModal');
        modal.classList.add('show');
        
        setTimeout(() => {
            modal.querySelector('.btn-outline').focus();
        }, 100);
        
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteAlert() {
        const modal = document.getElementById('deleteAlertModal');
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    function confirmDelete() {
        document.getElementById('deleteAccountForm').submit();
    }

    // Cancel Order Alert Functions (NEW)
    let currentOrderId = null;

    function openCancelAlert(orderId) {
        currentOrderId = orderId;
        const modal = document.getElementById('cancelOrderModal');
        const orderNumber = document.getElementById('cancelOrderNumber');
        
        // Format order number with leading zeros
        orderNumber.textContent = '#' + String(orderId).padStart(6, '0');
        
        modal.classList.add('show');
        
        setTimeout(() => {
            modal.querySelector('.btn-outline').focus();
        }, 100);
        
        document.body.style.overflow = 'hidden';
    }

    function closeCancelAlert() {
        const modal = document.getElementById('cancelOrderModal');
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
        currentOrderId = null;
    }

    function confirmCancelOrder() {
        if (currentOrderId) {
            document.getElementById('cancelOrderIdInput').value = currentOrderId;
            document.getElementById('cancelOrderForm').submit();
        }
    }

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = document.getElementById('deleteAlertModal');
        const cancelModal = document.getElementById('cancelOrderModal');
        
        // Delete modal click outside to close
        if (deleteModal) {
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    closeDeleteAlert();
                }
            });
        }
        
        // Cancel modal click outside to close (NEW)
        if (cancelModal) {
            cancelModal.addEventListener('click', function(e) {
                if (e.target === cancelModal) {
                    closeCancelAlert();
                }
            });
        }
        
        // Close modals with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (deleteModal && deleteModal.classList.contains('show')) {
                    closeDeleteAlert();
                }
                if (cancelModal && cancelModal.classList.contains('show')) {
                    closeCancelAlert();
                }
            }
        });
    });
</script>
</body>
</html>