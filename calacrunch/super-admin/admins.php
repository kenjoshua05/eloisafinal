<?php
require_once "auth_middleware.php"; // protect route
require_once "../db.php";

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'created') $statusMessage = '✅ Admin account created successfully!';
    if ($_GET['status'] === 'deleted') $statusMessage = '✅ Admin account deleted successfully!';
    if ($_GET['status'] === 'error') $statusMessage = '⚠️ Error processing request.';
}

// Fetch all admins
$stmt = $pdo->query("
    SELECT id, name, email, created_at
    FROM users 
    WHERE is_admin = 1 
    ORDER BY created_at DESC
");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate stats
$totalAdmins = count($admins);
$newAdminsThisMonth = array_filter($admins, fn($a) => strtotime($a['created_at']) > strtotime('-30 days'));
$newAdminsCount = count($newAdminsThisMonth);

// Set page-specific variables
$page_title = "Admins Management";

// Start output buffering to capture page content
ob_start();
?>

<div class="cookies-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Manage Admins</h1>
            <p class="page-description">Monitor administrator accounts, track admin activity, and manage system access to maintain secure and efficient administration of your platform.</p>
        </div>
        <div class="header-actions">
            <div class="stats-badges">
                <span class="stat-badge total">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 12l2 2 4-4"/>
                        <path d="M21 12c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1z"/>
                        <path d="M3 12c.552 0 1-.448 1-1s-.448-1-1-1-1 .448-1 1 .448 1 1 1z"/>
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    <?= $totalAdmins ?> Total Admins
                </span>
                
                <span class="stat-badge new">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        <circle cx="22" cy="8" r="2"/>
                    </svg>
                    <?= $newAdminsCount ?> New This Month
                </span>
            </div>
            <button id="openAddAdmin" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>
                Add New Admin
            </button>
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

    <!-- Admins Table -->
    <?php if (!empty($admins)): ?>
        <div class="table-container">
            <div class="table-wrapper">
                <table class="data-table admins-table">
                    <thead>
                        <tr>
                            <th>Admin ID</th>
                            <th>Administrator Info</th>
                            <th>Status</th>
                            <th>Account Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td class="table-id">#<?= $admin['id'] ?></td>
                            <td class="table-customer">
                                <div class="customer-info">
                                    <div class="customer-details">
                                        <div class="customer-name">
                                            <?= htmlspecialchars($admin['name']) ?>
                                            <span class="admin-badge">Admin</span>
                                        </div>
                                        <div class="customer-email"><?= htmlspecialchars($admin['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="table-activity">
                                <span class="activity-badge active">
                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor">
                                        <circle cx="4" cy="4" r="4"/>
                                    </svg>
                                    Administrator
                                </span>
                            </td>
                            <td class="table-date">
                                <div class="date-info">
                                    <div class="date"><?= date("M d, Y", strtotime($admin['created_at'])) ?></div>
                                    <div class="time"><?= date("H:i", strtotime($admin['created_at'])) ?></div>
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
                    <path d="M9 12l2 2 4-4"/>
                    <circle cx="12" cy="12" r="10"/>
                </svg>
            </div>
            <h3>No admins found</h3>
            <p>Administrator accounts will appear here</p>
            <button onclick="openAddModal()" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>
                Add First Admin
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Add Admin Modal -->
<div id="addAdminModal" class="dialog-overlay">
    <div class="dialog-content">
        <div class="dialog-header">
            <h2 class="dialog-title">Add New Administrator</h2>
            <p class="dialog-description">Create a new administrator account with full system access.</p>
        </div>
        
        <form method="POST" action="create_admin.php" class="dialog-form">
            <div class="form-group">
                <label for="admin_name" class="form-label">Full Name</label>
                <input type="text" name="name" id="admin_name" class="form-input" placeholder="Enter administrator name" required>
            </div>

            <div class="form-group">
                <label for="admin_email" class="form-label">Email Address</label>
                <input type="email" name="email" id="admin_email" class="form-input" placeholder="Enter email address" required>
            </div>

            <div class="form-group">
                <label for="admin_password" class="form-label">Password</label>
                <input type="password" name="password" id="admin_password" class="form-input" placeholder="Enter secure password" required minlength="8">
                <p class="form-hint">Password must be at least 8 characters long</p>
            </div>

            <div class="form-group">
                <label for="admin_confirm_password" class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" id="admin_confirm_password" class="form-input" placeholder="Confirm password" required>
            </div>

            <div class="dialog-footer">
                <button type="button" class="btn btn-outline" onclick="closeAddModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Admin Account</button>
            </div>
        </form>
    </div>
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
                <h2 class="dialog-title">Delete Administrator</h2>
                <p class="dialog-description">Are you sure you want to delete administrator "<span id="deleteAdminName"></span>"? This action cannot be undone and will revoke all admin privileges.</p>
            </div>
            <button type="button" class="dialog-close" onclick="closeDeleteAlert()" aria-label="Close">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="m11.7816 4.03157c.0824-.08235.0824-.21569 0-.29804-.0824-.08235-.2157-.08235-.2981 0L7.50002 7.70343 3.51909 3.73353c-.08235-.08235-.21569-.08235-.29804 0-.08235.08235-.08235.21569 0 .29804L7.20196 7.99996 3.22002 11.9819c-.08235.0823-.08235.2156 0 .298.08235.0823.21569.0823.29804 0L7.50002 8.29647l3.98093 3.97003c.0824.0823.2157.0823.2981 0 .0824-.0824.0824-.2157 0-.298L8.29808 7.99996l3.98152-3.96839z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <div class="dialog-footer">
            <button type="button" class="btn btn-outline" onclick="closeDeleteAlert()">Cancel</button>
            <a href="#" id="confirmDeleteLink" class="btn btn-danger">Delete Administrator</a>
        </div>
    </div>
</div>

<script>
// Add Admin Modal Functions
function openAddModal() {
    // Clear form values
    document.getElementById('admin_name').value = '';
    document.getElementById('admin_email').value = '';
    document.getElementById('admin_password').value = '';
    document.getElementById('admin_confirm_password').value = '';

    // Show modal with animation
    const modal = document.getElementById('addAdminModal');
    modal.classList.add('show');
    
    // Focus the first input after a small delay to ensure modal is visible
    setTimeout(() => {
        document.getElementById('admin_name').focus();
    }, 100);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeAddModal() {
    const modal = document.getElementById('addAdminModal');
    modal.classList.remove('show');
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Delete Alert Functions
let deleteAdminId = null;

function openDeleteAlert(id, name) {
    deleteAdminId = id;
    document.getElementById('deleteAdminName').textContent = name;
    document.getElementById('confirmDeleteLink').href = 'delete_admin.php?id=' + id;
    
    const modal = document.getElementById('deleteAlertModal');
    modal.classList.add('show');
    
    // Focus the cancel button for accessibility
    setTimeout(() => {
        modal.querySelector('.btn-outline').focus();
    }, 100);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeDeleteAlert() {
    const modal = document.getElementById('deleteAlertModal');
    modal.classList.remove('show');
    deleteAdminId = null;
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Password validation
function validatePasswords() {
    const password = document.getElementById('admin_password');
    const confirmPassword = document.getElementById('admin_confirm_password');
    
    if (password.value !== confirmPassword.value) {
        confirmPassword.setCustomValidity('Passwords do not match');
    } else {
        confirmPassword.setCustomValidity('');
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addAdminModal');
    const deleteModal = document.getElementById('deleteAlertModal');
    const addBtn = document.getElementById('openAddAdmin');
    const passwordField = document.getElementById('admin_password');
    const confirmPasswordField = document.getElementById('admin_confirm_password');
    
    // Open add modal when button is clicked
    if (addBtn) {
        addBtn.onclick = function(e) {
            e.preventDefault();
            openAddModal();
        };
    }
    
    // Password validation
    if (passwordField && confirmPasswordField) {
        passwordField.addEventListener('input', validatePasswords);
        confirmPasswordField.addEventListener('input', validatePasswords);
    }
    
    // Close modals when clicking outside
    if (addModal) {
        addModal.addEventListener('click', function(e) {
            if (e.target === addModal) {
                closeAddModal();
            }
        });
    }
    
    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteAlert();
            }
        });
    }
    
    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (addModal && addModal.classList.contains('show')) {
                closeAddModal();
            }
            if (deleteModal && deleteModal.classList.contains('show')) {
                closeDeleteAlert();
            }
        }
    });
});
</script>

<?php
// Capture the page content
$content = ob_get_clean();

// Include the master layout
include './components/layout.php';
?>