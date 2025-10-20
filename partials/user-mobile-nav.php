<?php
// Get current section
$currentSection = isset($_GET['section']) ? $_GET['section'] : 'home';

// Get resident info from session
$residentName = isset($_SESSION['resident_name']) ? $_SESSION['resident_name'] : 'Juan Dela Cruz';
$residentBarangay = isset($_SESSION['resident_barangay']) ? $_SESSION['resident_barangay'] : 'Barangay 123, Pasay City';
$residentAvatar = isset($_SESSION['resident_avatar']) ? $_SESSION['resident_avatar'] : 'https://via.placeholder.com/80';
$residentInitial = strtoupper(substr($residentName, 0, 2));
?>
<!-- Mobile Bottom Navigation Bar (Primary for Mobile) -->
<nav class="mobile-bottom-nav d-md-none">
    <a href="?section=home" class="nav-item <?php echo $currentSection === 'home' ? 'active' : ''; ?>">
        <svg class="nav-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
        </svg>
        <span>Home</span>
    </a>
    
    <a href="?section=resources" class="nav-item <?php echo $currentSection === 'resources' ? 'active' : ''; ?>">
        <svg class="nav-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 16v-4"></path>
            <path d="M12 8h.01"></path>
        </svg>
        <span>Resources</span>
    </a>
    
    <a href="?section=alerts" class="nav-item nav-alert <?php echo $currentSection === 'alerts' ? 'active' : ''; ?>">
        <div class="alert-button">
            <svg class="nav-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <span>Alert</span>
    </a>
    
    <a href="?section=notifications" class="nav-item <?php echo $currentSection === 'notifications' ? 'active' : ''; ?>">
        <div class="notification-badge">
            <svg class="nav-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <span class="badge">3</span>
        </div>
        <span>Notifications</span>
    </a>
    
    <a href="?section=profile" class="nav-item <?php echo $currentSection === 'profile' ? 'active' : ''; ?>">
        <svg class="nav-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <span>Profile</span>
    </a>
</nav>

<!-- Desktop/Tablet Sidebar (Shows on larger screens) -->
<aside class="user-sidebar d-none d-md-block">
    <div class="sidebar-header">
        <div class="user-profile-header">
            <div class="user-avatar-large">
                <img src="<?php echo htmlspecialchars($residentAvatar); ?>" alt="User Avatar" id="userAvatarImg">
            </div>
            <h3 class="user-name" id="userName"><?php echo htmlspecialchars($residentName); ?></h3>
            <p class="user-location">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <?php echo htmlspecialchars($residentBarangay); ?>
            </p>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h4 class="nav-section-title">Main Menu</h4>
            
            <a href="?section=home" class="nav-link <?php echo $currentSection === 'home' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                </svg>
                <span>Home</span>
            </a>
            
            <a href="?section=profile" class="nav-link <?php echo $currentSection === 'profile' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>My Account</span>
            </a>
            
            <a href="?section=notifications" class="nav-link <?php echo $currentSection === 'notifications' ? 'active' : ''; ?>">
                <div class="nav-link-content">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span>Notifications</span>
                </div>
                <span class="notification-count">3</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Services</h4>
            
            <a href="?section=resources" class="nav-link <?php echo $currentSection === 'resources' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4"></path>
                    <path d="M12 8h.01"></path>
                </svg>
                <span>Resource Sharing</span>
            </a>
            
            <a href="?section=alerts" class="nav-link nav-link-danger <?php echo $currentSection === 'alerts' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <span>Report Emergency</span>
            </a>
            
            <a href="?section=announcements" class="nav-link <?php echo $currentSection === 'announcements' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>Announcements</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Security</h4>
            
            <a href="?section=verification" class="nav-link <?php echo $currentSection === 'verification' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
                <span>Verification Status</span>
                <span class="status-badge status-verified">Verified</span>
            </a>
            
            <a href="?section=settings" class="nav-link <?php echo $currentSection === 'settings' ? 'active' : ''; ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M12 1v6m0 6v6m5.2-13.2l-4.2 4.2m0 6l4.2 4.2M23 12h-6m-6 0H1m18.2 5.2l-4.2-4.2m0-6l4.2-4.2"></path>
                </svg>
                <span>Settings & Privacy</span>
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <a href="?section=help" class="help-link">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            Help & Support
        </a>
        <a href="../../logout.php" class="btn btn-outline-danger btn-sm w-100 mt-2" id="logoutBtn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Logout
        </a>
    </div>
</aside>