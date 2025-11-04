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

ob_start();

?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #e0e7f1 0%, #d4dce8 100%);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Inter', sans-serif;
        min-height: 100vh;
    }

    .dashboard-container {
        padding: 2.5rem;
        max-width: 1600px;
        margin: 0 auto;
    }

    .dashboard-header {
        margin-bottom: 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-left h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .date-range {
        color: #6b7280;
        font-size: 0.95rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .header-stats {
        display: flex;
        gap: 3rem;
        align-items: center;
    }

    .header-stat {
        text-align: right;
    }

    .header-stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a2e;
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .header-stat-label {
        font-size: 0.9rem;
        color: #6b7280;
        font-weight: 500;
    }

    .header-stat-sublabel {
        font-size: 0.85rem;
        color: #9ca3af;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1a1a2e;
    }

    .card-menu {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .card-menu:hover {
        background: rgba(0, 0, 0, 0.1);
    }

    /* Revenue Gauge Card */
    .revenue-card {
        grid-column: 1;
    }

    .gauge-container {
        position: relative;
        width: 240px;
        height: 240px;
        margin: 2rem auto;
    }

    .gauge-value {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .gauge-value-amount {
        font-size: 2.8rem;
        font-weight: 700;
        color: #1a1a2e;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .gauge-value-label {
        font-size: 0.9rem;
        color: #6b7280;
        font-weight: 500;
    }

    .legend-items {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-top: 2rem;
    }

    .legend-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .legend-item:last-child {
        border-bottom: none;
    }

    .legend-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        color: #4b5563;
        font-weight: 500;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .legend-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a1a2e;
    }

    /* Status Distribution Card */
    .status-card {
        grid-column: 2;
    }

    .details-section {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 16px;
    }

    .detail-item {
        text-align: center;
    }

    .detail-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 0.25rem;
    }

    .detail-label {
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 500;
    }

    .stream-chart-container {
        position: relative;
        height: 220px;
        margin-top: 1rem;
    }

    /* Trend Card */
    .trend-card {
        grid-column: 1 / -1;
    }

    .trend-content {
        display: flex;
        gap: 2rem;
        align-items: center;
    }

    .trend-chart {
        flex: 1;
        height: 280px;
    }

    .trend-legend {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        min-width: 200px;
    }

    .trend-legend-item {
        padding: 1rem 1.5rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.2s;
        cursor: pointer;
    }

    .trend-legend-item:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateX(4px);
    }

    .trend-legend-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
    }

    .trend-legend-label {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1a1a2e;
    }

    /* Products Card */
    .products-card {
        grid-column: 1;
    }

    /* Orders Table Card */
    .orders-card {
        grid-column: 2;
    }

    .table-container {
        overflow: visible;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    thead th {
        text-align: left;
        font-size: 0.8rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    tbody td {
        padding: 1rem 0;
        font-size: 0.9rem;
        color: #374151;
        border-bottom: 1px solid rgba(0, 0, 0, 0.04);
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 0.35rem 0.9rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-confirmed {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-delivered {
        background: #d1fae5;
        color: #065f46;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .mini-stat-card {
        background: rgba(255, 255, 255, 0.6);
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
    }

    .mini-stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 0.25rem;
    }

    .mini-stat-label {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 500;
    }

    @media (max-width: 1200px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .revenue-card,
        .status-card,
        .trend-card,
        .products-card,
        .orders-card {
            grid-column: 1;
        }

        .header-stats {
            gap: 2rem;
        }

        .trend-content {
            flex-direction: column;
        }

        .trend-legend {
            flex-direction: row;
            flex-wrap: wrap;
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.5rem;
        }

        .header-left h1 {
            font-size: 2rem;
        }

        .header-stats {
            width: 100%;
            justify-content: space-between;
            gap: 1rem;
        }

        .header-stat-value {
            font-size: 1.8rem;
        }

        .details-section {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .mini-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="header-left">
            <h1>Dashboard</h1>
            <div class="date-range">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <?php echo date('M j', strtotime('-7 days')) . ' - ' . date('M j, Y'); ?>
            </div>
        </div>
        <div class="header-stats">
            <div class="header-stat">
                <div class="header-stat-value"><?php echo number_format($stats['total_orders']); ?></div>
                <div class="header-stat-label">Total Orders</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-value"><?php echo number_format($stats['total_users']); ?></div>
                <div class="header-stat-label">Total Users</div>
            </div>
        </div>
    </div>

    <!-- Mini Stats -->
    <div class="mini-stats">
        <div class="mini-stat-card">
            <div class="mini-stat-value">₱<?php echo number_format($stats['total_revenue'], 0); ?></div>
            <div class="mini-stat-label">Total Revenue</div>
        </div>
        <div class="mini-stat-card">
            <div class="mini-stat-value"><?php echo number_format($stats['total_orders']); ?></div>
            <div class="mini-stat-label">All Orders</div>
        </div>
        <div class="mini-stat-card">
            <div class="mini-stat-value"><?php echo number_format($stats['total_products']); ?></div>
            <div class="mini-stat-label">Products</div>
        </div>
        <div class="mini-stat-card">
            <div class="mini-stat-value"><?php echo number_format($stats['total_users']); ?></div>
            <div class="mini-stat-label">Customers</div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="dashboard-grid">
        <!-- Revenue Breakdown -->
        <div class="dashboard-card revenue-card">
            <div class="card-header">
                <div class="card-title">Revenue by Status</div>
                <div class="card-menu">⋮</div>
            </div>
            <div class="gauge-container">
                <canvas id="gaugeChart"></canvas>
                <div class="gauge-value">
                    <div class="gauge-value-amount">₱<?php echo number_format($stats['total_revenue']/1000, 1); ?>K</div>
                    <div class="gauge-value-label">Total Revenue</div>
                </div>
            </div>
            <div class="legend-items">
                <?php 
                $status_colors = [
                    'pending' => '#fbbf24',
                    'confirmed' => '#3b82f6',
                    'delivered' => '#10b981',
                    'cancelled' => '#ef4444'
                ];
                foreach ($order_status as $status): 
                    $revenue_stmt = $pdo->prepare("SELECT COALESCE(SUM(total_price), 0) AS revenue FROM orders WHERE status = ?");
                    $revenue_stmt->execute([$status['status']]);
                    $revenue = $revenue_stmt->fetch(PDO::FETCH_ASSOC)['revenue'];
                ?>
                <div class="legend-item">
                    <div class="legend-label">
                        <div class="legend-dot" style="background: <?php echo $status_colors[$status['status']]; ?>"></div>
                        <span><?php echo ucfirst($status['status']); ?></span>
                    </div>
                    <div class="legend-value">₱<?php echo number_format($revenue/1000, 1); ?>K</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Order Status Distribution -->
        <div class="dashboard-card status-card">
            <div class="card-header">
                <div class="card-title">Order Details</div>
                <div class="card-menu">⋮</div>
            </div>
            <div class="details-section">
                <div class="detail-item">
                    <div class="detail-value"><?php echo number_format($stats['total_orders']); ?></div>
                    <div class="detail-label">Total Orders</div>
                </div>
                <div class="detail-item">
                    <div class="detail-value">
                        <?php 
                        $delivered = array_filter($order_status, fn($s) => $s['status'] === 'delivered');
                        $delivered_count = $delivered ? reset($delivered)['count'] : 0;
                        $engagement = $stats['total_orders'] > 0 ? round(($delivered_count / $stats['total_orders']) * 100) : 0;
                        echo $engagement;
                        ?>%
                    </div>
                    <div class="detail-label">Delivered Rate</div>
                </div>
                <div class="detail-item">
                    <div class="detail-value">
                        <?php 
                        $pending = array_filter($order_status, fn($s) => $s['status'] === 'pending');
                        $pending_count = $pending ? reset($pending)['count'] : 0;
                        $pending_percent = $stats['total_orders'] > 0 ? round(($pending_count / $stats['total_orders']) * 100) : 0;
                        echo $pending_percent;
                        ?>%
                    </div>
                    <div class="detail-label">Pending</div>
                </div>
            </div>
            <div class="stream-chart-container">
                <canvas id="streamChart"></canvas>
            </div>
        </div>

        <!-- Trend Chart -->
        <div class="dashboard-card trend-card">
            <div class="card-header">
                <div class="card-title">Revenue Trend - Last 7 Days</div>
                <div class="card-menu">⋮</div>
            </div>
            <div class="trend-content">
                <div class="trend-chart">
                    <canvas id="trendChart"></canvas>
                </div>
                <div class="trend-legend">
                    <div class="trend-legend-item">
                        <div class="trend-legend-dot" style="background: linear-gradient(135deg, #ff6b6b, #ee5a6f);"></div>
                        <div class="trend-legend-label">Revenue Peak</div>
                    </div>
                    <div class="trend-legend-item">
                        <div class="trend-legend-dot" style="background: linear-gradient(135deg, #4ecdc4, #44a3a5);"></div>
                        <div class="trend-legend-label">Orders Flow</div>
                    </div>
                    <div class="trend-legend-item">
                        <div class="trend-legend-dot" style="background: linear-gradient(135deg, #95e1d3, #76c7c0);"></div>
                        <div class="trend-legend-label">Growth Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="dashboard-card products-card">
            <div class="card-header">
                <div class="card-title">Top 5 Products</div>
                <div class="card-menu">⋮</div>
            </div>
            <div style="height: 300px;">
                <canvas id="productsChart"></canvas>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="dashboard-card orders-card">
            <div class="card-header">
                <div class="card-title">Recent Orders</div>
                <div class="card-menu">⋮</div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                            <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif';

    // Gauge Chart (Doughnut with cutout)
    const gaugeCtx = document.getElementById('gaugeChart').getContext('2d');
    new Chart(gaugeCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_map(fn($s) => ucfirst($s['status']), $order_status)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_map(fn($s) => $s['count'], $order_status)); ?>,
                backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#ef4444'],
                borderWidth: 0,
                cutout: '75%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        }
    });

    // Stream Chart
    const streamCtx = document.getElementById('streamChart').getContext('2d');
    new Chart(streamCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $daily_orders)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_map(fn($d) => $d['orders'], $daily_orders)); ?>,
                backgroundColor: 'rgba(239, 68, 68, 0.3)',
                borderColor: 'rgba(239, 68, 68, 0.8)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            },
            scales: {
                y: {
                    display: false,
                    beginAtZero: true
                },
                x: {
                    display: false
                }
            }
        }
    });

    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $daily_revenue)); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode(array_map(fn($d) => floatval($d['revenue']), $daily_revenue)); ?>,
                borderColor: '#ff6b6b',
                backgroundColor: 'rgba(255, 107, 107, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 3,
                pointBorderColor: '#ff6b6b'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        callback: value => '₱' + value.toLocaleString()
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Products Chart
    const productsCtx = document.getElementById('productsChart').getContext('2d');
    new Chart(productsCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_map(fn($p) => $p['name'], $top_products)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_map(fn($p) => $p['total_quantity'], $top_products)); ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderRadius: 8,
                barThickness: 32
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

<?php
$content = ob_get_clean();
include './components/layout.php';
?>