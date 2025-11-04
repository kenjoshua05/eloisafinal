<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: super-admin/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Successful - CrunchCala</title>
  <link rel="stylesheet" href="style.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
      background: hsl(210 40% 98%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    .success-container {
      background: hsl(0 0% 100%);
      border-radius: 12px;
      box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
      border: 1px solid hsl(214.3 31.8% 91.4%);
      max-width: 600px;
      width: 100%;
      overflow: hidden;
      animation: fadeInUp 0.6s ease-out;
    }

    .celebration-header {
      position: relative;
      height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .celebration-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
    }

    .celebration-particles {
      position: absolute;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 2;
    }

    .particle {
      position: absolute;
      width: 8px;
      height: 8px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      animation: float 3s ease-in-out infinite;
    }

    .particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { top: 30%; right: 15%; animation-delay: 0.5s; }
    .particle:nth-child(3) { bottom: 25%; left: 20%; animation-delay: 1s; }
    .particle:nth-child(4) { bottom: 30%; right: 25%; animation-delay: 1.5s; }
    .particle:nth-child(5) { top: 40%; left: 50%; animation-delay: 2s; }

    .content {
      padding: 2.5rem 2rem;
      text-align: center;
    }

    .success-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: hsl(142.1 76.2% 36.3% / 0.1);
      color: hsl(142.1 76.2% 36.3%);
      padding: 0.5rem 1rem;
      border-radius: 6px;
      font-size: 0.875rem;
      font-weight: 500;
      margin-bottom: 1.5rem;
      border: 1px solid hsl(142.1 76.2% 36.3% / 0.2);
    }

    .check-icon {
      width: 16px;
      height: 16px;
      background: hsl(142.1 76.2% 36.3%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 10px;
    }

    h1 {
      font-size: 2rem;
      font-weight: 600;
      color: hsl(222.2 84% 4.9%);
      margin-bottom: 1rem;
      line-height: 1.2;
    }

    .description {
      font-size: 1rem;
      color: hsl(215.4 16.3% 46.9%);
      margin-bottom: 2rem;
      line-height: 1.6;
    }

    .order-details {
      background: hsl(210 40% 98%);
      border-radius: 8px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid hsl(214.3 31.8% 91.4%);
    }

    .order-details h3 {
      font-size: 0.875rem;
      font-weight: 600;
      color: hsl(222.2 84% 4.9%);
      margin-bottom: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.025em;
    }

    .order-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.5rem;
    }

    .order-info:last-child {
      margin-bottom: 0;
    }

    .order-info span:first-child {
      color: hsl(215.4 16.3% 46.9%);
      font-size: 0.875rem;
    }

    .order-info span:last-child {
      color: hsl(222.2 84% 4.9%);
      font-weight: 500;
      font-size: 0.875rem;
    }

    .button-group {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      background: hsl(222.2 84% 4.9%);
      color: hsl(210 40% 98%);
      padding: 0.75rem 1.5rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      border: 1px solid transparent;
    }

    .btn-primary:hover {
      background: hsl(222.2 84% 4.9% / 0.9);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-secondary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      background: transparent;
      color: hsl(222.2 84% 4.9%);
      padding: 0.75rem 1.5rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      border: 1px solid hsl(214.3 31.8% 91.4%);
    }

    .btn-secondary:hover {
      background: hsl(210 40% 98%);
      border-color: hsl(214.3 31.8% 81.4%);
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.7;
      }
      50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 1;
      }
    }

    @media (min-width: 640px) {
      .button-group {
        flex-direction: row;
      }
      
      .content {
        padding: 3rem 2.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="success-container">
    <div class="celebration-header">
      <img src="img/success.png" alt="Celebration" class="celebration-image" onerror="this.style.display='none'">
      <div class="celebration-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
      </div>
    </div>
    
    <div class="content">
      <div class="success-badge">
        <div class="check-icon">✓</div>
        Order Confirmed
      </div>
      
      <h1>Thank You for Your Order!</h1>
      <p class="description">
        Your order has been successfully placed and is being processed. 
        We'll send you updates about your order status via email.
      </p>
      
      <div class="order-details">
        <h3>Order Information</h3>
        <div class="order-info">
          <span>Order ID:</span>
          <span>#<?php echo isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 'ORD' . date('Ymd') . rand(100, 999); ?></span>
        </div>
        <div class="order-info">
          <span>Order Date:</span>
          <span><?php echo date('M d, Y'); ?></span>
        </div>
        <div class="order-info">
          <span>Status:</span>
          <span>Processing</span>
        </div>
      </div>
      
      <div class="button-group">
        <a href="user_profile.php?tab=orders" class="btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"/>
          </svg>
          View My Orders
        </a>
        <a href="index.php" class="btn-secondary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          Continue Shopping
        </a>
      </div>
    </div>
  </div>
</body>
</html>