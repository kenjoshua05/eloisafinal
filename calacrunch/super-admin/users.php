<?php
require_once "auth_middleware.php"; // protect route
require_once "../db.php";

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'deleted') $statusMessage = '✅ User deleted successfully!';
    if ($_GET['status'] === 'error') $statusMessage = '⚠️ Error deleting user.';
}

// Fetch all non-admin users with additional stats
$stmt = $pdo->query("
    SELECT u.id, u.name, u.email, u.created_at,
           COUNT(DISTINCT o.id) as order_count,
           COALESCE(SUM(o.total_price), 0) as total_spent,
           MAX(o.created_at) as last_order_date
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.is_admin = 0 
    GROUP BY u.id, u.name, u.email, u.created_at
    ORDER BY u.created_at DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate stats
$totalUsers = count($users);
$activeUsers = array_filter($users, fn($u) => $u['order_count'] > 0);
$totalActiveUsers = count($activeUsers);
$newUsersThisMonth = array_filter($users, fn($u) => strtotime($u['created_at']) > strtotime('-30 days'));
$newUsersCount = count($newUsersThisMonth);

// Set page-specific variables
$page_title = "Users Management";

// Start output buffering to capture page content
ob_start();
?>

<div class="cookies-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Manage Users</h1>
            <p class="page-description">Monitor customer accounts, track user activity and order history, and manage user access to maintain a healthy customer base and support system.</p>
        </div>
        <div class="header-actions">
            <div class="stats-badges">
                <span class="stat-badge total">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <?= $totalUsers ?> Total Users
                </span>
                <span class="stat-badge active">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <?= $totalActiveUsers ?> Active
                </span>
                <span class="stat-badge new">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        <circle cx="22" cy="8" r="2"/>
                    </svg>
                    <?= $newUsersCount ?> New This Month
                </span>
            </div>
        </div>
    </div>

    <!-- Status Message -->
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

    <!-- Users Table -->
    <?php if (!empty($users)): ?>
        <div class="table-container">
            <div class="table-wrapper">
                <table class="data-table users-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Customer Info</th>
                            <th>Activity</th>
                            <th>Total Spent</th>
                            <th>Last Order</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="table-id">#<?= $user['id'] ?></td>
                            <td class="table-customer">
                                <div class="customer-info">
                                    <div class="customer-avatar">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </div>
                                    <div class="customer-details">
                                        <div class="customer-name"><?= htmlspecialchars($user['name']) ?></div>
                                        <div class="customer-email"><?= htmlspecialchars($user['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="table-activity">
                                <div class="activity-info">
                                    <div class="order-count">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 3h18v18H3zM9 9h6v6H9z"/>
                                        </svg>
                                        <?= $user['order_count'] ?> orders
                                    </div>
                                    <?php if ($user['order_count'] > 0): ?>
                                        <span class="activity-badge active">Active Customer</span>
                                    <?php else: ?>
                                        <span class="activity-badge inactive">No Orders</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="table-price">
                                <?php if ($user['total_spent'] > 0): ?>
                                    ₱<?= number_format($user['total_spent'], 2) ?>
                                <?php else: ?>
                                    <span class="no-spending">₱0.00</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-date">
                                <?php if ($user['last_order_date']): ?>
                                    <div class="date-info">
                                        <div class="date"><?= date("M d, Y", strtotime($user['last_order_date'])) ?></div>
                                        <div class="time"><?= date("H:i", strtotime($user['last_order_date'])) ?></div>
                                    </div>
                                <?php else: ?>
                                    <span class="no-date">Never ordered</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-date">
                                <div class="date-info">
                                    <div class="date"><?= date("M d, Y", strtotime($user['created_at'])) ?></div>
                                    <div class="time"><?= date("H:i", strtotime($user['created_at'])) ?></div>
                                </div>
                            </td>
                            <td class="table-actions">
                                <div class="action-buttons">
                                    <button class="btn btn-danger btn-sm" onclick="openDeleteAlert('<?= $user['id'] ?>', '<?= htmlspecialchars($user['name'], ENT_QUOTES) ?>')" title="Delete user">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3,6 5,6 21,6"/>
                                            <path d="m19,6v14a2,2 0 0,1-2,2H7a2,2 0 0,1-2-2V6m3,0V4a2,2 0 0,1,2-2h4a2,2 0 0,1,2,2v2"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <h3>No users yet</h3>
            <p>Customer accounts will appear here when users start registering</p>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteAlertModal" class="dialog-overlay">
  <div class="dialog-content alert-dialog">
    <div class="dialog-header">
      <div class="alert-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
          <path d="M12 9v4"/>
          <path d="m12 17 .01 0"/>
        </svg>
      </div>
      <div class="alert-content">
        <h2 class="dialog-title">Delete User</h2>
        <p class="dialog-description">
          Are you sure you want to delete "<span id="deleteUserName"></span>"?
          This action cannot be undone and will remove all associated data.
        </p>
      </div>
    </div>

    <div class="alert-dialog-footer">
      <button type="button" class="btn btn-outline" onclick="closeDeleteAlert()">Cancel</button>
      <button type="button" id="confirmDeleteBtn" class="btn btn-destructive">Delete User</button>
    </div>
  </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="POST" action="delete_user.php" style="display:none;">
  <input type="hidden" name="id" id="deleteUserId">
</form>

<script>
// Delete Modal Logic
let deleteUserId = null;

function openDeleteAlert(id, name) {
  deleteUserId = id;
  document.getElementById('deleteUserName').textContent = name;
  document.getElementById('deleteUserId').value = id;
  const modal = document.getElementById('deleteAlertModal');
  modal.classList.add('show');
  document.body.style.overflow = 'hidden';
  setTimeout(() => modal.querySelector('.btn-outline').focus(), 100);
}

function closeDeleteAlert() {
  const modal = document.getElementById('deleteAlertModal');
  modal.classList.remove('show');
  document.body.style.overflow = 'auto';
  deleteUserId = null;
}

// Submit delete form when confirmed
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
  if (deleteUserId) document.getElementById('deleteForm').submit();
});

// Click outside closes modal
document.getElementById('deleteAlertModal').addEventListener('click', function(e) {
  if (e.target === this) closeDeleteAlert();
});

// Escape key closes modal
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDeleteAlert();
});
</script>

<?php
// Capture the page content
$content = ob_get_clean();

// Include the master layout
include './components/layout.php';
?>