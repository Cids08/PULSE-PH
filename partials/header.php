<?php
// Get admin info from session
$adminName = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin User';
$adminInitial = strtoupper(substr($adminName, 0, 1));
?>
<header class="header">
    <div class="header-content">
        <h2 class="page-title" id="page-title"><?php echo htmlspecialchars($pageTitle); ?></h2>
        <div class="header-actions">
            <button class="icon-btn" id="messages-btn" title="Messages">
                <i class="fas fa-envelope"></i>
                <span class="badge-count">3</span>
            </button>
            <button class="icon-btn" id="notifications-btn" title="Notifications">
                <i class="fas fa-bell"></i>
                <span class="badge-count">5</span>
            </button>
            <div class="header-profile">
                <div class="profile-avatar"><?php echo htmlspecialchars($adminInitial); ?></div>
                <span class="profile-name"><?php echo htmlspecialchars($adminName); ?></span>
            </div>
        </div>
    </div>
</header>