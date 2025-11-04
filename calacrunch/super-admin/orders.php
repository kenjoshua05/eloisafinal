<?php
require_once "auth_middleware.php";
require_once "../db.php";

// Handle status update from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
    header("Location: orders.php?status=updated&filter=" . ($_POST['filter'] ?? 'all') . "&page=" . ($_POST['page'] ?? 1));
    exit;
}

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status']) && $_GET['status'] === 'updated') {
    $statusMessage = '✅ Order status updated successfully!';
}

// Get filter and page from URL
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Count total orders for pagination
$countSql = "SELECT COUNT(*) as total FROM orders o";
if ($filter !== 'all') {
    $countSql .= " WHERE o.status = :filter";
}

$countStmt = $pdo->prepare($countSql);
if ($filter !== 'all') {
    $countStmt->execute([':filter' => $filter]);
} else {
    $countStmt->execute();
}
$totalOrders = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalOrders / $limit);

// Fetch orders with pagination
$sql = "
    SELECT o.*, u.name AS customer_name, u.email, u.mobile, 
           p.name AS product_name, p.image AS product_image, p.price
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
";

// Add WHERE clause if filtering
if ($filter !== 'all') {
    $sql .= " WHERE o.status = :filter";
}

$sql .= " ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
if ($filter !== 'all') {
    $stmt->bindValue(':filter', $filter, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get counts for all statuses
$allOrders = $pdo->query("SELECT * FROM orders")->fetchAll(PDO::FETCH_ASSOC);
$pending = array_filter($allOrders, fn($o) => $o['status'] === 'pending');
$confirmed = array_filter($allOrders, fn($o) => $o['status'] === 'confirmed');
$delivered = array_filter($allOrders, fn($o) => $o['status'] === 'delivered');
$cancelled = array_filter($allOrders, fn($o) => $o['status'] === 'cancelled');

$page_title = "Orders Management";
ob_start();
?>

<style>
.filter-badges {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.filter-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    background: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #666;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.filter-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: rgba(255, 255, 255, 0.6);
}

.filter-badge.active {
    color: #fff;
    border: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.filter-badge.all.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.filter-badge.pending.active {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.filter-badge.confirmed.active {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.filter-badge.delivered.active {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.filter-badge.cancelled.active {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.filter-badge svg {
    width: 16px;
    height: 16px;
}

.filter-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    background: rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
}

.filter-badge.active .filter-count {
    background: rgba(255, 255, 255, 0.25);
}

/* Pagination Styles */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 16px;
}

.pagination-info {
    font-size: 0.875rem;
    color: #666;
}

.pagination-info strong {
    color: #1a1a1a;
    font-weight: 600;
}

.pagination {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    background: rgba(255, 255, 255, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #666;
    text-decoration: none;
    transition: all 0.2s ease;
}

.page-link:hover:not(.disabled):not(.active) {
    background: rgba(255, 255, 255, 0.7);
    border-color: rgba(255, 255, 255, 0.8);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.page-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
}

.page-link.disabled {
    opacity: 0.4;
    cursor: not-allowed;
    pointer-events: none;
}

.page-link svg {
    width: 18px;
    height: 18px;
}

.page-ellipsis {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    color: #999;
    font-weight: 600;
}

.empty-icon i {
    font-size: 64px;
    color: #ff9100;
}

.customer-mobile {
    text-decoration: underline;
    color: #31302fff; 
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    gap: 0.25rem;
}

.action-btn svg {
    width: 14px;
    height: 14px;
}

.action-btn.view {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.action-btn.view:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.action-btn.update {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.action-btn.update:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(240, 147, 251, 0.4);
}
</style>

<div class="cookies-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Manage Orders</h1>
            <p class="page-description">Monitor and manage all customer orders, update order statuses, and track deliveries to ensure smooth order fulfillment and customer satisfaction.</p>
        </div>
        <div class="header-actions">
            <div class="filter-badges">
                <a href="orders.php?filter=all" class="filter-badge all <?= $filter === 'all' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    All Orders
                    <span class="filter-count"><?= count($allOrders) ?></span>
                </a>
                
                <a href="orders.php?filter=pending" class="filter-badge pending <?= $filter === 'pending' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                    Pending
                    <span class="filter-count"><?= count($pending) ?></span>
                </a>
                
                <a href="orders.php?filter=confirmed" class="filter-badge confirmed <?= $filter === 'confirmed' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22,4 12,14.01 9,11.01"/>
                    </svg>
                    Confirmed
                    <span class="filter-count"><?= count($confirmed) ?></span>
                </a>
                
                <a href="orders.php?filter=delivered" class="filter-badge delivered <?= $filter === 'delivered' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 3h5v5"/>
                        <path d="M8 3H3v5"/>
                        <path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/>
                        <path d="M21 3l-7.828 7.828A4 4 0 0 0 12 13.657V22"/>
                    </svg>
                    Delivered
                    <span class="filter-count"><?= count($delivered) ?></span>
                </a>
                
                <a href="orders.php?filter=cancelled" class="filter-badge cancelled <?= $filter === 'cancelled' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m15 9-6 6"/>
                        <path d="m9 9 6 6"/>
                    </svg>
                    Cancelled
                    <span class="filter-count"><?= count($cancelled) ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Status Message -->
    <?php if ($statusMessage): ?>
        <div class="status-message success">
            <div class="status-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22,4 12,14.01 9,11.01"/>
                </svg>
            </div>
            <span><?= htmlspecialchars($statusMessage) ?></span>
        </div>
    <?php endif; ?>

    <!-- Orders Table -->
    <?php if (!empty($orders)): ?>
        <div class="table-container">
             <div class="scroll-area">
                <div class="scroll-content">
                <table class="data-table orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Total</th>
                            <th>Delivery Address</th>
                            <th>Status</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="table-id">#<?= $order['id'] ?></td>
                            <td class="table-customer">
                                <div class="customer-info">
                                    <div class="customer-name"><?= htmlspecialchars($order['customer_name']) ?></div>
                                    <div class="customer-email"><?= htmlspecialchars($order['email']) ?></div>
                                    <div class="customer-mobile"><?= htmlspecialchars($order['mobile']) ?></div>
                                </div>
                            </td>
                            <td class="table-product">
                                <div class="product-info">
                                    <?php if (!empty($order['product_image'])): ?>
                                        <div class="product-image">
                                            <img src="../<?= htmlspecialchars($order['product_image']) ?>" alt="<?= htmlspecialchars($order['product_name']) ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="no-image">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                                <circle cx="9" cy="9" r="2"/>
                                                <path d="M21 15l-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                          
                            <td class="table-price">₱<?= number_format($order['total_price'], 2) ?></td>
                            <td class="table-address">
                               <div class="address-info">
                                    <div class="address-text"><?= nl2br(htmlspecialchars($order['address'])) ?></div>
                                    <?php if ($order['latitude'] && $order['longitude']): ?>
                                        <div class="coordinates">
                                            <a href="javascript:void(0);" 
                                            onclick="openMapModal(<?= $order['latitude'] ?>, <?= $order['longitude'] ?>)" 
                                            class="view-map-link">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" 
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"/>
                                                    <circle cx="12" cy="10" r="3"/>
                                            </svg>
                                            View Map
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="table-status">
                                <span class="status-badge <?= $order['status'] ?>">
                                    <?php
                                    $statusIcons = [
                                        'pending' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
                                        'confirmed' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>',
                                        'delivered' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="M21 3l-7.828 7.828A4 4 0 0 0 12 13.657V22"/></svg>',
                                        'cancelled' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>'
                                    ];
                                    echo $statusIcons[$order['status']] ?? '';
                                    ?>
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
        
                            <td class="table-actions">
                                <div class="action-buttons">
                                    <button type="button" class="action-btn view" onclick='openViewModal(<?= json_encode($order) ?>)'>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    
                                    </button>
                                    <button type="button" class="action-btn update" onclick='openUpdateModal(<?= json_encode($order) ?>)'>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                 </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination-container">
            <div class="pagination-info">
                Showing <strong><?= $offset + 1 ?></strong> to <strong><?= min($offset + $limit, $totalOrders) ?></strong> of <strong><?= $totalOrders ?></strong> orders
            </div>
            
            <div class="pagination">
                <!-- Previous Button -->
                <a href="?filter=<?= $filter ?>&page=<?= max(1, $page - 1) ?>" 
                   class="page-link <?= $page <= 1 ? 'disabled' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </a>

                <?php
                // Calculate page range to show
                $range = 2;
                $start = max(1, $page - $range);
                $end = min($totalPages, $page + $range);

                // Show first page
                if ($start > 1) {
                    echo '<a href="?filter=' . $filter . '&page=1" class="page-link">1</a>';
                    if ($start > 2) {
                        echo '<span class="page-ellipsis">...</span>';
                    }
                }

                // Show page numbers
                for ($i = $start; $i <= $end; $i++) {
                    $activeClass = $i === $page ? 'active' : '';
                    echo '<a href="?filter=' . $filter . '&page=' . $i . '" class="page-link ' . $activeClass . '">' . $i . '</a>';
                }

                // Show last page
                if ($end < $totalPages) {
                    if ($end < $totalPages - 1) {
                        echo '<span class="page-ellipsis">...</span>';
                    }
                    echo '<a href="?filter=' . $filter . '&page=' . $totalPages . '" class="page-link">' . $totalPages . '</a>';
                }
                ?>

                <!-- Next Button -->
                <a href="?filter=<?= $filter ?>&page=<?= min($totalPages, $page + 1) ?>" 
                   class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </a>
            </div>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <h3>No <?= $filter !== 'all' ? $filter : '' ?> orders</h3>
            <p><?= $filter !== 'all' ? "No orders with '$filter' status found" : "Orders from customers will appear here when they start placing orders" ?></p>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './components/layout.php';
include './components/map_modal.php';
include './components/view_order_modal.php';
include './components/update_order_modal.php';
?>