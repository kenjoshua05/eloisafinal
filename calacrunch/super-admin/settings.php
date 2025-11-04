<?php
require_once "auth_middleware.php"; // protect route
require_once "../db.php";

// Fetch current admin data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'updated') $statusMessage = '✅ Account updated successfully!';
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
            $stmt->execute([$name, $email, $hashedPassword, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $_SESSION['user_id']]);
        }

        $_SESSION['user_name'] = $name;
        header("Location: settings.php?status=updated");
        exit;
    } catch (Exception $e) {
        header("Location: settings.php?status=error");
        exit;
    }
}

// Handle delete account
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    
    session_destroy();
    header("Location: login.php");
    exit;
}

// Set page-specific variables
$page_title = "Settings";

// Start output buffering to capture page content
ob_start();
?>

<div class="cookies-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Account Settings</h1>
            <p class="page-description">Manage your account information, update your credentials, and configure your administrator profile settings.</p>
        </div>
        <div class="header-actions">
            <span class="stat-badge total">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Administrator Account
            </span>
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

    <!-- Settings Cards -->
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
                        <p>Update your account details and personal information.</p>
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
                        value="<?= htmlspecialchars($admin['name']) ?>" 
                        required
                        placeholder="Enter your full name"
                    >
                    <p class="form-hint">This is the name that will be displayed across the admin panel.</p>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        class="form-input" 
                        value="<?= htmlspecialchars($admin['email']) ?>" 
                        required
                        placeholder="Enter your email address"
                    >
                    <p class="form-hint">Your email address is used for login and notifications.</p>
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
                    <p class="form-hint">Password must be at least 8 characters long. Leave blank to keep your current password.</p>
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
                        <p>View your account details and creation date.</p>
                    </div>
                </div>
            </div>
            <div class="settings-info-grid">
                <div class="info-item">
                    <span class="info-label">Account ID</span>
                    <span class="info-value">#<?= $admin['id'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Account Type</span>
                    <span class="info-value">
                        <span class="admin-badge">Administrator</span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Created Date</span>
                    <span class="info-value"><?= date("M d, Y", strtotime($admin['created_at'])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Created Time</span>
                    <span class="info-value"><?= date("H:i", strtotime($admin['created_at'])) ?></span>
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
                    <p>Permanently delete your administrator account and all associated data. This action cannot be undone and you will be logged out immediately.</p>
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

<!-- Delete Alert Dialog -->
<div id="deleteAlertModal" class="dialog-overlay">
    <div class="alert-dialog-content">
        <!-- Header -->
        <div class="alert-dialog-header">
            <div class="alert-dialog-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 9V13M12 17.02L12.01 16.99M22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2C17.523 2 22 6.477 22 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="alert-dialog-text">
                <h2 class="alert-dialog-title">Are you absolutely sure?</h2>
                <p class="alert-dialog-description">
                    This action cannot be undone. This will permanently delete your administrator account and remove all your data from our database. You will be logged out immediately.
                </p>
            </div>
        </div>

        <!-- Footer -->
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

<style>

.settings-grid {
    display: grid;
    gap: 24px;
    margin-top: 24px;
}

.settings-card {
    background: rgba(255, 255, 255, 0.15); /* semi-transparent */
    border: 1px solid rgba(255, 255, 255, 0.25); /* subtle frosted border */
    border-radius: 16px;
    overflow: hidden;
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.settings-card-header {
    padding: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.settings-card-title {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.settings-card-title svg {
    flex-shrink: 0;
    margin-top: 2px;
    color: #6b7280;
}

.settings-card-title h2 {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin: 0 0 4px 0;
}

.settings-card-title p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

.settings-card-form {
    padding: 24px;
}

.settings-card-footer {
    padding: 16px 24px;
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
}



/* Form Divider */
.form-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 24px 0;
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
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-value {
    font-size: 14px;
    font-weight: 500;
    color: #111827;
}

/* Danger Card */


/* Danger Zone Card - Glass Style */
.danger-card {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(220, 38, 38, 0.35); /* subtle red border */
    border-radius: 16px;
    overflow: hidden;
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow: 0 6px 20px rgba(220, 38, 38, 0.15);
}

/* Header */
.danger-card .settings-card-header {
    background: rgba(220, 38, 38, 0.08); /* faint red tint */
    border-bottom: 1px solid rgba(220, 38, 38, 0.2);
    padding: 1rem 1.25rem;
}

.danger-card .settings-card-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #dc2626;
}

.danger-card .settings-card-title h2 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
    color: #dc2626;
}

.danger-card .settings-card-title p {
    font-size: 0.85rem;
    color: rgba(220, 38, 38, 0.8);
    margin: 2px 0 0;
}

/* Content */
.danger-content {
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    background: rgba(255, 255, 255, 0.05); /* softer glass background */
}

/* Info text */
.danger-info h3 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #b91c1c;
    margin: 0 0 6px 0;
}

.danger-info p {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0;
    line-height: 1.5;
}

/* Buttons */
.btn-danger-outline {
    background: rgba(255, 255, 255, 0.15);
    color: #dc2626;
    border: 1px solid rgba(220, 38, 38, 0.3);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    transition: all 0.2s ease;
}

.btn-danger-outline:hover {
    background: rgba(220, 38, 38, 0.1);
    border-color: rgba(220, 38, 38, 0.5);
}

.btn-danger {
    background: #dc2626;
    color: white;
    border: 1px solid #dc2626;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}

.btn-danger:hover {
    background: #b91c1c;
    border-color: #b91c1c;
}



/* Responsive */
@media (max-width: 768px) {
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
}
</style>

<script>
// Delete Alert Functions
function openDeleteAlert() {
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
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

function confirmDelete() {
    // Submit the hidden form to delete the account
    document.getElementById('deleteAccountForm').submit();
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteAlertModal');
    
    // Close modal when clicking outside
    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteAlert();
            }
        });
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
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