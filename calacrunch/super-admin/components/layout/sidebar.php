<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
$userName = $_SESSION['user_name'] ?? 'Guest';
$userInitials = strtoupper(substr($userName, 0, 2));
?>


<div class="sidebar-header">
    <div class="sidebar-brand">
        <span class="brand-text">🥥CalaCrunch</span>
    </div>
</div>

<nav class="sidebar-nav">
    <div class="nav-section">
        <span class="nav-section-label">Overview</span>
        <ul class="nav-list">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
           
        </ul>
    </div>

    <div class="nav-section">
        <span class="nav-section-label">Content Management</span>
        <ul class="nav-list">
            <li class="nav-item">
                <a href="cookies.php" class="nav-link <?php echo ($current_page == 'cookies') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v4"/>
                        <path d="M12 18v4"/>
                        <path d="M4.93 4.93l2.83 2.83"/>
                        <path d="M16.24 16.24l2.83 2.83"/>
                        <path d="M2 12h4"/>
                        <path d="M18 12h4"/>
                    </svg>
                    <span class="nav-text">Cookies</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="orders.php" class="nav-link <?php echo ($current_page == 'orders') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    <span class="nav-text">Orders</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="nav-section">
        <span class="nav-section-label">User Management</span>
        <ul class="nav-list">
            <li class="nav-item">
                <a href="users.php" class="nav-link <?php echo ($current_page == 'users') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                    <span class="nav-text">Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admins.php" class="nav-link <?php echo ($current_page == 'admins') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <span class="nav-text">Admins</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="nav-section">
        <span class="nav-section-label">Settings</span>
        <ul class="nav-list">
            <li class="nav-item">
                <a href="settings.php" class="nav-link <?php echo ($current_page == 'settings') ? 'active' : ''; ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12.22 2h-.44a2 2 0 00-2 2v.18a2 2 0 01-1 1.73l-.43.25a2 2 0 01-2 0l-.15-.08a2 2 0 00-2.73.73l-.22.38a2 2 0 000 2l.08.15a2 2 0 01-.73 2.73l-.25.43a2 2 0 01-1.73 1v.44a2 2 0 002 2h.18a2 2 0 011.73 1l.25.43a2 2 0 010 2l-.08.15a2 2 0 00.73 2.73l.38.22a2 2 0 002 0l.15-.08a2 2 0 012.73.73l.43.25a2 2 0 011 1.73v.44a2 2 0 002 2h.44a2 2 0 002-2v-.18a2 2 0 011-1.73l.43-.25a2 2 0 012 0l.15.08a2 2 0 002.73-.73l.22-.39a2 2 0 000-2l-.08-.15a2 2 0 01.73-2.73l.25-.43a2 2 0 011.73-1h.44a2 2 0 002-2v-.44a2 2 0 00-2-2h-.18a2 2 0 01-1.73-1l-.25-.43a2 2 0 010-2l.08-.15a2 2 0 00-.73-2.73l-.39-.22a2 2 0 00-2 0l-.15.08a2 2 0 01-2.73-.73l-.43-.25a2 2 0 01-1-1.73V4a2 2 0 00-2-2z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="sidebar-footer">
    <div class="nav-item user-dropdown">
        <button class="user-dropdown-trigger" id="userDropdownTrigger">
            <div class="user-avatar">
                <span class="avatar-text"><?php echo $userInitials; ?></span>
            </div>
            <div class="user-info">
                <span class="user-name">
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?>
                </span>
                <span class="user-role">
                    <?php echo ($_SESSION['is_admin'] ?? 0) ? 'Super Admin' : 'User'; ?>
                </span>
            </div>
            <svg class="dropdown-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </button>
        <div class="user-dropdown-menu" id="userDropdownMenu">
            <a href="logout.php" class="dropdown-item logout-item">
                <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16,17 21,12 16,7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Logout</span>
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const trigger = document.getElementById('userDropdownTrigger');
    const dropdown = trigger.closest('.user-dropdown');
    
    trigger.addEventListener('click', function(e) {
        e.preventDefault();
        dropdown.classList.toggle('active');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('active');
        }
    });
});
</script>