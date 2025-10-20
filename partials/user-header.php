<?php
// Get resident info from session
$residentName = isset($_SESSION['resident_name']) ? $_SESSION['resident_name'] : 'Juan Dela Cruz';
$residentBarangay = isset($_SESSION['resident_barangay']) ? $_SESSION['resident_barangay'] : 'Barangay 76-A';
$residentInitial = strtoupper(substr($residentName, 0, 2));
?>
<header class="user-header d-none d-md-block">
    <div class="container-fluid">
        <div class="row align-items-center py-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center">
                    <div class="header-logo">
                        <h2 class="mb-0">LocalLoop PH</h2>
                        <small class="text-muted">Resident Portal</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-outline-primary btn-sm me-2" id="quickResourceBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4"></path>
                        <path d="M12 8h.01"></path>
                    </svg>
                    Quick Share
                </button>
                <div class="d-inline-block position-relative me-2">
                    <button class="btn btn-light btn-sm position-relative" id="notificationDropdown" data-bs-toggle="dropdown">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 9px;">
                            3
                        </span>
                    </button>
                    <!-- Notification Dropdown -->
                    <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <li class="dropdown-header">Notifications</li>
                        <li><a class="dropdown-item" href="?section=notifications"><small>New announcement posted</small><br><span class="text-muted" style="font-size: 11px;">2 mins ago</span></a></li>
                        <li><a class="dropdown-item" href="?section=notifications"><small>Resource request approved</small><br><span class="text-muted" style="font-size: 11px;">1 hour ago</span></a></li>
                        <li><a class="dropdown-item" href="?section=notifications"><small>Emergency alert nearby</small><br><span class="text-muted" style="font-size: 11px;">3 hours ago</span></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center text-primary" href="?section=notifications"><small>View All Notifications</small></a></li>
                    </ul>
                </div>
                <div class="dropdown d-inline-block">
                    <button class="btn user-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar-sm"><?php echo htmlspecialchars($residentInitial); ?></div>
                        <span class="d-none d-lg-inline ms-2"><?php echo htmlspecialchars($residentName); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?section=profile">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            My Profile
                        </a></li>
                        <li><a class="dropdown-item" href="?section=verification">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            Verification Status
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="?section=settings">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M12 1v6m0 6v6"></path>
                            </svg>
                            Settings
                        </a></li>
                        <li><a class="dropdown-item text-danger" href="../../logout.php" id="headerLogoutBtn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Header (Shows only on mobile) -->
<header class="mobile-header d-md-none">
    <div class="container-fluid">
        <div class="row align-items-center py-3">
            <div class="col-6">
                <h3 class="mobile-header-title mb-0">LocalLoop PH</h3>
            </div>
            <div class="col-6 text-end">
                <button class="btn btn-light btn-sm position-relative" id="mobileNotificationBtn" data-bs-toggle="offcanvas" data-bs-target="#notificationOffcanvas">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 9px;">
                        3
                    </span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Notification Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="notificationOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Notifications</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="notification-list">
            <a href="?section=notifications" class="notification-item">
                <div class="notification-icon bg-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                </div>
                <div class="notification-content">
                    <p class="mb-1"><strong>New Announcement</strong></p>
                    <small class="text-muted">Barangay assembly meeting on Oct 15</small>
                    <div class="notification-time">2 minutes ago</div>
                </div>
            </a>
            <a href="?section=notifications" class="notification-item">
                <div class="notification-icon bg-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 11 12 14 22 4"></polyline>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                </div>
                <div class="notification-content">
                    <p class="mb-1"><strong>Request Approved</strong></p>
                    <small class="text-muted">Your resource request has been approved</small>
                    <div class="notification-time">1 hour ago</div>
                </div>
            </a>
            <a href="?section=notifications" class="notification-item">
                <div class="notification-icon bg-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    </svg>
                </div>
                <div class="notification-content">
                    <p class="mb-1"><strong>Emergency Alert</strong></p>
                    <small class="text-muted">Fire reported in Zone 3, Block 2</small>
                    <div class="notification-time">3 hours ago</div>
                </div>
            </a>
        </div>
        <div class="p-3">
            <a href="?section=notifications" class="btn btn-primary w-100" data-bs-dismiss="offcanvas">View All Notifications</a>
        </div>
    </div>
</div>