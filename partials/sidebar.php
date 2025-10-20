<?php
// Get current section
$currentSection = isset($_GET['section']) ? $_GET['section'] : 'dashboard';

// Get admin info from session
$adminName = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin User';
$adminRole = isset($_SESSION['admin_role']) ? $_SESSION['admin_role'] : 'Administrator';
$adminInitial = strtoupper(substr($adminName, 0, 1));
?>
<aside class="sidebar" id="sidebar" data-collapsed="false">
    <div class="sidebar-header">
        <div class="logo-container">
            <h1 class="logo">LocalLoop PH</h1>
            <p class="logo-subtitle">Barangay Management</p>
        </div>
        <button class="toggle-btn" id="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <a href="?section=dashboard" class="nav-link <?php echo $currentSection === 'dashboard' ? 'active' : ''; ?>" data-section="dashboard" title="Dashboard">
            <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>
        <a href="?section=residents" class="nav-link <?php echo $currentSection === 'residents' ? 'active' : ''; ?>" data-section="residents" title="Resident Management">
            <span class="nav-icon"><i class="fas fa-users"></i></span>
            <span class="nav-text">Resident Management</span>
        </a>
        <a href="?section=resources" class="nav-link <?php echo $currentSection === 'resources' ? 'active' : ''; ?>" data-section="resources" title="Resource Management">
            <span class="nav-icon"><i class="fas fa-box"></i></span>
            <span class="nav-text">Resource Management</span>
        </a>
        <a href="?section=alerts" class="nav-link <?php echo $currentSection === 'alerts' ? 'active' : ''; ?>" data-section="alerts" title="Alert & Emergency">
            <span class="nav-icon"><i class="fas fa-exclamation-triangle"></i></span>
            <span class="nav-text">Alert & Emergency</span>
        </a>
        <a href="?section=communication" class="nav-link <?php echo $currentSection === 'communication' ? 'active' : ''; ?>" data-section="communication" title="Communication">
            <span class="nav-icon"><i class="fas fa-comments"></i></span>
            <span class="nav-text">Communication</span>
        </a>
        <a href="?section=users" class="nav-link <?php echo $currentSection === 'users' ? 'active' : ''; ?>" data-section="users" title="System Configuration">
            <span class="nav-icon"><i class="fas fa-cog"></i></span>
            <span class="nav-text">System Configuration</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar"><?php echo htmlspecialchars($adminInitial); ?></div>
            <div class="admin-details">
                <p class="admin-name"><?php echo htmlspecialchars($adminName); ?></p>
                <p class="admin-role"><?php echo htmlspecialchars($adminRole); ?></p>
            </div>
        </div>
        <button class="logout-btn" id="sidebar-logout-btn" title="Logout">
            <span class="logout-icon"><i class="fas fa-sign-out-alt"></i></span>
            <span class="logout-text">Logout</span>
        </button>
    </div>
</aside>