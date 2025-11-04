<?php
// Get user data for modal
if (isset($_SESSION['user_id'])) {
    require_once "db.php";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $modalUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!-- User Profile Modal -->
<div id="userProfileModal" class="modal-overlay" onclick="closeUserModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2>User Profile</h2>
            <button class="modal-close" onclick="closeUserModal()" aria-label="Close modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="profile-section">
                <div class="profile-avatar-large">
                    <?php echo strtoupper(substr($modalUser['name'], 0, 1)); ?>
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($modalUser['name']); ?></h3>
                    <p class="profile-email"><?php echo htmlspecialchars($modalUser['email']); ?></p>
                    <span class="profile-badge <?php echo $modalUser['is_admin'] ? 'admin-badge' : 'user-badge'; ?>">
                        <?php echo $modalUser['is_admin'] ? 'Administrator' : 'User'; ?>
                    </span>
                </div>
            </div>
            
            <div class="profile-details">
                <div class="detail-row">
                    <span class="detail-label">User ID</span>
                    <span class="detail-value">#<?php echo $modalUser['id']; ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Member Since</span>
                    <span class="detail-value"><?php echo date('F j, Y', strtotime($modalUser['created_at'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Account Type</span>
                    <span class="detail-value"><?php echo $modalUser['is_admin'] ? 'Administrator' : 'Regular User'; ?></span>
                </div>
            </div>
        </div>
        
        <div class="modal-footer">
            <?php if ($modalUser['is_admin']): ?>
                <a href="super-admin/dashboard.php" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt"></i>
                    Go to Dashboard
                </a>
            <?php endif; ?>
            <a href="super-admin/logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>
</div>