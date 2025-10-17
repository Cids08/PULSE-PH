// ==================== INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', function() {
    console.log('User app loaded successfully');
    loadPartials();
    initializeEventListeners();
});

// ==================== LOAD HTML PARTIALS ====================
function loadPartials() {
    console.log('Loading user partials...');
    
    // Load mobile bottom navigation
    fetch('../../partials/user-mobile-nav.html')
        .then(response => {
            if (!response.ok) throw new Error('Mobile nav not found');
            return response.text();
        })
        .then(data => {
            document.getElementById('mobile-nav-container').innerHTML = data;
            initializeMobileNavigation();
            console.log('Mobile nav loaded');
        })
        .catch(error => {
            console.error('Error loading mobile nav:', error);
        });

    // Load header (optional)
    fetch('../../partials/user-header.html')
        .then(response => {
            if (!response.ok) throw new Error('Header not found');
            return response.text();
        })
        .then(data => {
            document.getElementById('header-container').innerHTML = data;
            console.log('Header loaded');
        })
        .catch(error => {
            console.log('No user header found, skipping...');
            document.getElementById('header-container').style.display = 'none';
        });

    // Load home page (default)
    loadPage('home');
}

// ==================== LOAD PAGE CONTENT ====================
function loadPage(page) {
    console.log('Loading page:', page);
    
    const pageFiles = {
        'home': 'home.html',
        'profile': 'profile.html',
        'notifications': 'notifications.html',
        'resources': 'resources.html',
        'alert': 'alert.html',
        'announcements': 'announcements.html',
        'verification': '../../modules/user/verification.html',
        'settings': '../../modules/user/settings.html'
    };

    const pageTitles = {
        'home': 'Home',
        'profile': 'My Profile',
        'notifications': 'Notifications',
        'resources': 'Resources',
        'alert': 'Report Emergency',
        'announcements': 'Announcements',
        'verification': 'Verification',
        'settings': 'Settings'
    };

    const filePath = pageFiles[page] || pageFiles['home'];

    fetch(filePath)
        .then(response => {
            if (!response.ok) throw new Error('Page not found: ' + filePath);
            return response.text();
        })
        .then(data => {
            document.getElementById('content-container').innerHTML = data;
            updatePageTitle(pageTitles[page] || 'LocalLoop PH');
            console.log('Page loaded:', page);
            
            // Add body class for styling
            document.body.className = 'user-app ' + page + '-page';
            
            // Update active nav items
            updateActiveNavigation(page);
            
            // Scroll to top on page change
            window.scrollTo(0, 0);
        })
        .catch(error => {
            console.error('Error loading page:', error);
            document.getElementById('content-container').innerHTML = 
                '<div class="container"><div class="alert alert-warning mt-4"><h5>Page Under Development</h5><p>This feature is coming soon!</p></div></div>';
        });
}

// ==================== UPDATE ACTIVE NAVIGATION ====================
function updateActiveNavigation(page) {
    // Update mobile nav active state
    const mobileNavItems = document.querySelectorAll('[data-page]');
    mobileNavItems.forEach(item => {
        if (item.getAttribute('data-page') === page) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });
}

// ==================== UPDATE PAGE TITLE ====================
function updatePageTitle(title) {
    document.title = 'LocalLoop PH - ' + title;
}

// ==================== MOBILE NAVIGATION ====================
function initializeMobileNavigation() {
    const navItems = document.querySelectorAll('[data-page]');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            navItems.forEach(i => i.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Load the corresponding page
            const page = this.getAttribute('data-page');
            if (page) {
                loadPage(page);
            }
            
            // Add haptic feedback (if supported)
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
        });
    });
    
    // Set home as active on load
    const homeLink = document.querySelector('[data-page="home"]');
    if (homeLink) {
        homeLink.classList.add('active');
    }
}

// ==================== GENERAL EVENT LISTENERS ====================
function initializeEventListeners() {
    // Handle online/offline status
    window.addEventListener('online', function() {
        showToast('Back online!', 'success');
    });
    
    window.addEventListener('offline', function() {
        showToast('You are offline', 'warning');
    });
    
    // Handle back button for single page app
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.page) {
            loadPage(event.state.page);
        }
    });
}

// ==================== LOGOUT HANDLER ====================
function handleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        console.log('Logging out...');
        window.location.href = '../../index.html';
    }
}

// ==================== UTILITY FUNCTIONS ====================

// Show toast notification
function showToast(message, type = 'info') {
    console.log(`[${type.toUpperCase()}] ${message}`);
    
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} position-fixed top-0 start-50 translate-middle-x mt-3`;
    toast.style.zIndex = '9999';
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Format date function
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return date.toLocaleDateString('en-US', options);
}

// Get user location (if needed)
function getUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                console.log('Location:', position.coords.latitude, position.coords.longitude);
            },
            function(error) {
                console.error('Location error:', error);
            }
        );
    }
}

// Request notification permission
function requestNotificationPermission() {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission().then(function(permission) {
            console.log('Notification permission:', permission);
        });
    }
}

// Mark as Read
function markAsRead(id) {
    const item = document.querySelector(`.notification-item[data-id="${id}"]`);
    if (item) {
        item.classList.remove('unread');
        showToast('Marked as read', 'success');
        updateBadgeCount();
    }
}

// Mark All as Read
function markAllAsRead() {
    document.querySelectorAll('.notification-item.unread').forEach(item => {
        item.classList.remove('unread');
    });
    showToast('All notifications marked as read', 'success');
    updateBadgeCount();
}

// Delete Notification
function deleteNotification(id) {
    if (confirm('Delete this notification?')) {
        const item = document.querySelector(`.notification-item[data-id="${id}"]`);
        if (item) {
            item.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                item.remove();
                updateBadgeCount();
                checkEmpty();
            }, 300);
            showToast('Notification deleted', 'info');
        }
    }
}

// Clear All Notifications
function clearAll() {
    if (confirm('Clear all notifications? This cannot be undone.')) {
        document.querySelectorAll('.notification-item').forEach(item => {
            item.style.animation = 'slideOut 0.3s ease-out';
        });
        setTimeout(() => {
            document.querySelectorAll('.notification-item').forEach(item => item.remove());
            updateBadgeCount();
            checkEmpty();
        }, 300);
        showToast('All notifications cleared', 'info');
    }
}

// Update Badge Count
function updateBadgeCount() {
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    const badges = document.querySelectorAll('[data-page="notifications"] .badge');
    badges.forEach(badge => {
        badge.textContent = unreadCount;
        if (unreadCount === 0) {
            badge.style.display = 'none';
        } else {
            badge.style.display = 'inline-block';
        }
    });
}

// Check if Empty
function checkEmpty() {
    const hasNotifications = document.querySelectorAll('.notification-item').length > 0;
    const emptyState = document.querySelector('.empty-state');
    const tabContent = document.querySelector('.tab-content');
    
    if (!hasNotifications) {
        if (tabContent) tabContent.style.display = 'none';
        if (emptyState) emptyState.style.display = 'flex';
    }
}

// Save Settings
function saveSettings() {
    showToast('Settings saved successfully!', 'success');
    try {
        const modal = bootstrap.Modal.getInstance(document.getElementById('settingsModal'));
        if (modal) modal.hide();
    } catch (e) {
        console.log('Modal not found');
    }
}