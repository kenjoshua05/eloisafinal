<?php
// dashboard.php
require_once "auth_middleware.php";
require_once "../db.php";

$page_title = "Dashboard";

$stats = [];

// Total Revenue (only delivered orders)
$stmt = $pdo->query("SELECT COALESCE(SUM(total_price), 0) AS total_revenue FROM orders WHERE status = 'delivered'");
$stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];

// Total Orders
$stmt = $pdo->query("SELECT COUNT(*) AS total_orders FROM orders");
$stats['total_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];

// Total Products
$stmt = $pdo->query("SELECT COUNT(*) AS total_products FROM products");
$stats['total_products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

// Total Users
$stmt = $pdo->query("SELECT COUNT(*) AS total_users FROM users WHERE is_admin = 0");
$stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

// Orders by Status
$order_status = $pdo->query("SELECT status, COUNT(*) AS count FROM orders GROUP BY status")
                   ->fetchAll(PDO::FETCH_ASSOC);

// Revenue by day (last 7 days) - only delivered orders
$daily_revenue = $pdo->query("
    SELECT DATE(created_at) AS date,
           SUM(total_price) AS revenue,
           COUNT(*) AS orders
    FROM orders 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
      AND status = 'delivered'
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Daily Orders (all statuses) for the chart
$daily_orders = $pdo->query("
    SELECT DATE(created_at) AS date,
           COUNT(*) AS orders
    FROM orders 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Top Products (only delivered orders)
$top_products = $pdo->query("
    SELECT p.name,
           SUM(o.quantity) AS total_quantity,
           SUM(o.total_price) AS total_revenue
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.status = 'delivered'
    GROUP BY o.product_id, p.name
    ORDER BY total_quantity DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent Orders
$recent_orders = $pdo->query("
    SELECT o.id,
           u.name AS user_name,
           p.name AS product_name,
           o.quantity,
           o.total_price,
           o.status,
           o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
    ORDER BY o.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Calculate revenue growth
$prev_week_revenue = $pdo->query("
    SELECT COALESCE(SUM(total_price), 0) AS revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
      AND created_at < DATE_SUB(CURDATE(), INTERVAL 7 DAY)
      AND status = 'delivered'
")->fetch(PDO::FETCH_ASSOC)['revenue'];

$current_week_revenue = $pdo->query("
    SELECT COALESCE(SUM(total_price), 0) AS revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
      AND status = 'delivered'
")->fetch(PDO::FETCH_ASSOC)['revenue'];

$revenue_growth = 0;
if ($prev_week_revenue > 0) {
    $revenue_growth = (($current_week_revenue - $prev_week_revenue) / $prev_week_revenue) * 100;
}

ob_start();

?>

<style>    

.dashboard {
    padding: 0 !important;
    margin: 0 !important;
}
.dashboard-header {
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-title {
    font-size: 3.25rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--foreground);
    line-height: 1.2;
}

.dashboard-title {
    font-size: 3.25rem;       /* bigger */
    font-weight: 700;         /* bold for presence */
    letter-spacing: -0.02em;  /* slightly tighter spacing */
    color: var(--foreground); /* keep it consistent with your theme */
    line-height: 1.2;         /* compact vertical rhythm */
}


    .overview-section {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .card {
    background: rgba(255, 255, 255, 0.25); /* frosted base */
    border-radius: 20px;
    padding: 1.25rem;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3); /* subtle glass edge */
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); /* soft depth */
    }

   .card.gradient-bg {
    background: linear-gradient(120deg, #ff9100 0%, #ffd84e 100%);
    color: white;
    border: none; /* cleaner look */
    box-shadow: 0 8px 24px rgba(255, 145, 0, 0.25); /* glow-y */
    }

    .card.gradient-bg .revenue-label,
    .card.gradient-bg .revenue-info {
        color: rgba(255, 255, 255, 0.9);
    }

    .card.gradient-bg .revenue-amount {
        color: white;
    }

    .card.gradient-bg .revenue-amount .decimal {
        color: rgba(255, 255, 255, 0.7);
    }

    .card.gradient-bg .growth-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

   .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        letter-spacing: -0.3px;
        color: #1a1a1a;
    }

    .card.gradient-bg .card-title {
        color: rgba(255, 255, 255, 0.95);
    }


    .card-link {
        font-size: 0.875rem;
        color: #666;
        text-decoration: underline;
        cursor: pointer;
    }

    .revenue-main {
        margin-bottom: 1rem;
    }

    .revenue-label {
        font-size: 0.875rem;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .revenue-amount {
        font-size: 3rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .revenue-amount .decimal {
        color: #999;
        font-weight: 300;
    }

    .revenue-info {
        font-size: 0.875rem;
        color: #666;
        margin-bottom: 1rem;
    }

    .growth-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.75rem;
        background: #e8f5e9;
        color: #2e7d32;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .growth-badge.negative {
        background: #ffebee;
        color: #c62828;
    }

    .chart-container {
        position: relative;
        height: 130px;
        margin-top: 1rem;
    }

    .revenue-side {
        display: flex;
        flex-direction: column;
    }

    .return-label {
        font-size: 0.875rem;
        color: #666;
        margin-bottom: 2px;
    }

    .return-period {
        font-size: 0.75rem;
        color: #999;
        margin-bottom: 0.5rem;
    }

    .return-amount {
        font-size: 2.5rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .return-amount .decimal {
        color: #999;
        font-weight: 300;
    }

    .bar-chart-container {
        flex: 1;
        display: flex;
        align-items: flex-end;
        gap: 0.75rem;
        padding: 0.5rem; 
        position: relative;
        min-height: 120px;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }


    .bar-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        height: 100%;
        justify-content: flex-end;
    }

  .bar {
        width: 100%;
        background: linear-gradient(180deg, #ffd700 0%, #ffed4e 100%);
        border-radius: 8px 8px 0 0;
        position: relative;
        transition: all 0.3s;
        min-height: 20px;
        cursor: pointer;
        animation: barGrowth 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        transform-origin: bottom;
    }

    @keyframes barGrowth {
        from {
            transform: scaleY(0);
            opacity: 0;
        }
        to {
            transform: scaleY(1);
            opacity: 1;
        }
    }

    .bar:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
    }

    .bar.gray {
        background: linear-gradient(180deg, #e0e0e0 0%, #f5f5f5 100%);
    }

    .bar.gray:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .bar-tooltip {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(-8px);
        background: #1a1a1a;
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s;
        z-index: 10;
    }

    .bar-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 4px solid transparent;
        border-top-color: #1a1a1a;
    }

    .bar-wrapper:hover .bar-tooltip {
        opacity: 1;
    }

    .bar-label {
        font-size: 0.75rem;
        color: #999;
    }

    .avg-line {
        position: absolute;
        width: 100%;
        height: 1px;
        background: #666;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .avg-label {
        background: #1a1a1a;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        white-space: nowrap;
    }

   /* Details Section */
.details-section {
    margin-bottom: 2rem;
}

.details-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
}

.details-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1a1a1a;
}

/* Grid Layout */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}

/* Glass Stat Cards */
.stat-card {
    background: rgba(255, 255, 255, 0.35); /* stronger glass */
    border-radius: 16px;
    padding: 1.25rem;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); /* slightly stronger depth */
    position: relative;
    overflow: hidden;
    color: #1a1a1a; /* ensure dark readable text */
}

/* Optional gradient accent cards */
.stat-card.yellow {
    background: linear-gradient(135deg, rgba(255,215,0,0.65), rgba(255,237,78,0.65));
}
.stat-card.pink {
    background: linear-gradient(135deg, rgba(255,179,217,0.65), rgba(255,201,227,0.65));
}
.stat-card.purple {
    background: linear-gradient(135deg, rgba(212,181,245,0.65), rgba(227,208,255,0.65));
}

/* Header Row */
.stat-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

/* Text */
.stat-title {
    font-size: 0.8rem;
    font-weight: 500;
    opacity: 0.9;
}
.stat-subtitle {
    font-size: 0.7rem;
    opacity: 0.65;
    margin-top: 0.2rem;
}

/* Values */
.stat-value {
    font-size: 1.5rem;
    font-weight: 500;
    margin-bottom: 0.25rem;
    color: #1a1a1a;
}

.stat-change {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.75rem;
    font-weight: 500;
}


/* Performance Section */
.performers-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

/* Glassy Cards */
/* Glassy Cards (more transparent) */
.performers-card {
    background: rgba(255, 255, 255, 0.2); /* lighter transparency */
    border-radius: 18px;
    padding: 1.5rem;
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(255, 255, 255, 0.35); /* frosted edge */
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12); /* slightly stronger to compensate */
    position: relative;
    overflow: hidden;
}


/* Header */
.performers-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.4); /* glassy divider */
}

.performers-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 600;
    color: #1a1a1a;
}

.performers-period {
    font-size: 0.85rem;
    color: #666;
}

/* List */
.performers-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.performer-item {
    display: grid;
    grid-template-columns: 1fr auto auto;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.25);
}
.performer-item:last-child {
    border-bottom: none;
}

/* Text */
.performer-name {
    font-size: 0.875rem;
    color: #1a1a1a;
    font-weight: 500;
}
.performer-gain {
    font-size: 0.85rem;
    color: #2e7d32;
    font-weight: 500;
}
.performer-gain.negative {
    color: #c62828;
}
.performer-value {
    font-size: 0.85rem;
    color: #444;
    text-align: right;
}

    .table-section {
        background: rgba(255, 255, 255, 0.15); /* more transparent */
        border: 1px solid rgba(255, 255, 255, 0.3); /* subtle frosted border */
        border-radius: 18px; /* consistent with cards */
        overflow: hidden;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        padding: 2rem;
    }

    .table-wrapper {
        overflow-x: auto;
        margin: 0 -2rem;
        padding: 0 2rem;
    }

    .table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .table-wrapper::-webkit-scrollbar-track {
        background: #f8f8f8;
        border-radius: 4px;
    }

    .table-wrapper::-webkit-scrollbar-thumb {
        background: #d0d0d0;
        border-radius: 4px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #b0b0b0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        min-width: 800px;
    }

    thead tr {
        border-bottom: 1px solid #d1cece79;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #666;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid #d1cece79;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-confirmed {
        background: #cce5ff;
        color: #004085;
    }

    .status-delivered {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    @media (max-width: 1200px) {
        .overview-section {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .performers-section {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .dashboard {
            padding: 1rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .revenue-amount {
            font-size: 2rem;
        }

        .return-amount {
            font-size: 1.75rem;
        }
    }
</style>

    <div class="dashboard">
    <div class="dashboard-header">
        <h1 class="dashboard-title">Overview</h1>
    </div>
    
    <div class="overview-section">
        <div class="card gradient-bg">
            <div class="revenue-main">
                <div class="revenue-label">Total Revenue</div>
                <div class="revenue-amount">
                    ₱<?php 
                        $revenue_parts = explode('.', number_format($stats['total_revenue'], 2, '.', ','));
                        echo $revenue_parts[0];
                    ?><span class="decimal">.<?php echo $revenue_parts[1]; ?></span>
                </div>
                <div class="revenue-info">
                    From delivered orders
                </div>
                <?php if ($revenue_growth != 0): ?>
                <span class="growth-badge <?php echo $revenue_growth < 0 ? 'negative' : ''; ?>">
                    <?php echo $revenue_growth > 0 ? '▲' : '▼'; ?> 
                    <?php echo abs(number_format($revenue_growth, 1)); ?>% This Week
                </span>
                <?php endif; ?>
            </div>

            <div class="chart-container">
                <canvas id="mainRevenueChart"></canvas>
            </div>
        </div>

        <div class="card revenue-side">
            <div>
                <div class="return-label">Orders This Week</div>
                <div class="return-period">Last 7 Days</div>
                <div class="return-amount">
                    <?php 
                        $weekly_orders = array_sum(array_column($daily_orders, 'orders'));
                        echo $weekly_orders;
                    ?>
                </div>
            </div>

            <div class="bar-chart-container">
                <?php 
               $max_orders = ($orders_array = array_column($daily_orders, 'orders')) ? max($orders_array) : 1;
                $avg_orders = $weekly_orders / max(count($daily_orders), 1);
                $months = ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'];
                
                for ($i = 0; $i < 6; $i++):
                    $order_count = isset($daily_orders[$i]) ? $daily_orders[$i]['orders'] : 0;
                    $height = ($order_count / $max_orders) * 100;
                    $isAboveAvg = $order_count >= $avg_orders;
                ?>
                <div class="bar-wrapper">
                    <div class="bar <?php echo $isAboveAvg ? '' : 'gray'; ?>" style="height: <?php echo $height; ?>%;">
                        <div class="bar-tooltip"><?php echo $order_count; ?> orders</div>
                    </div>
                    <span class="bar-label"><?php echo isset($daily_orders[$i]) ? date('M d', strtotime($daily_orders[$i]['date'])) : '-'; ?></span>
                </div>
                <?php endfor; ?>
                
                <div class="avg-line" style="bottom: <?php echo ($avg_orders / $max_orders) * 100; ?>%;">
                    <div class="avg-label">Avg <?php echo number_format($avg_orders, 0); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="details-section">
        <div class="details-header">
            <h2 class="details-title">Store Details</h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card yellow">
                <div class="stat-header-row">
                    <div>
                        <div class="stat-title">Total Orders</div>
                        <div class="stat-subtitle">All time orders placed</div>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_orders']); ?></div>
            </div>

            <div class="stat-card pink">
                <div class="stat-header-row">
                    <div>
                        <div class="stat-title">Total Products</div>
                        <div class="stat-subtitle">Active products in catalog</div>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_products']); ?></div>
            </div>

            <div class="stat-card purple">
                <div class="stat-header-row">
                    <div>
                        <div class="stat-title">Total Customers</div>
                        <div class="stat-subtitle">Registered users</div>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['total_users']); ?></div>
            </div>
        </div>
    </div>

    <div class="performers-section">
        <div class="performers-card">
            <div class="performers-header">
                <div class="performers-title">
                    <span>📈</span> Top Products
                </div>
                <div class="performers-period">Last 7d</div>
            </div>
            <div class="performers-list">
                <?php foreach ($top_products as $product): ?>
                <div class="performer-item">
                    <div class="performer-name"><?php echo htmlspecialchars($product['name']); ?></div>
                    <div class="performer-gain">+<?php echo $product['total_quantity']; ?> sold</div>
                    <div class="performer-value">₱<?php echo number_format($product['total_revenue'], 2); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="performers-card">
            <div class="performers-header">
                <div class="performers-title">
                    <span>📊</span> Orders by Status
                </div>
                <div class="performers-period">Current</div>
            </div>
            <div class="chart-container" style="height: 250px;">
                <canvas id="statusPieChart"></canvas>
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="card-header">
            <h3 class="card-title">Recent Orders</h3>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                        <td><?php echo $order['quantity']; ?></td>
                        <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
    
    // Main Revenue Chart
    const mainRevenueCtx = document.getElementById('mainRevenueChart').getContext('2d');
    new Chart(mainRevenueCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_map(function($d) { 
                return date('M d', strtotime($d['date'])); 
            }, $daily_revenue)); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode(array_map(function($d) { 
                    return floatval($d['revenue']); 
                }, $daily_revenue)); ?>,
                borderColor: 'rgba(255, 255, 255, 0.9)',
                backgroundColor: 'rgba(255, 179, 217, 0.49)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: 'rgba(255, 255, 255, 0.9)',
                pointBorderColor: '#ea6666ff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    padding: 12,
                    borderRadius: 8,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.y.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: {
                        display: false
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.7)',
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    border: {
                        display: false
                    },
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.7)',
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });

    // Status Pie Chart
    const statusPieCtx = document.getElementById('statusPieChart').getContext('2d');
    new Chart(statusPieCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_map(function($s) { 
                return ucfirst($s['status']); 
            }, $order_status)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_map(function($s) { 
                    return $s['count']; 
                }, $order_status)); ?>,
                backgroundColor: [
                    '#ffd700',
                    '#3b82f6',
                    '#10b981',
                    '#ef4444'
                ],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    padding: 12,
                    borderRadius: 8,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' orders';
                        }
                    }
                }
            }
        }
    });
</script>

<?php
$content = ob_get_clean();
include './components/layout.php';
?>