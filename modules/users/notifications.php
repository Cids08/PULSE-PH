<!-- CSS is loaded from separate file: css/notifications.css -->

<main class="notifications-page">
    <div class="container py-3">
        <!-- Notification Settings Card -->
        <div class="notification-settings-card mb-3">
            <div class="settings-header">
                <h6>Notification Preferences</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#settingsModal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M12 1v6m0 6v6m5.2-13.2l-4.2 4.2m0 6l4.2 4.2M23 12h-6m-6 0H1m18.2 5.2l-4.2-4.2m0-6l4.2-4.2"></path>
                    </svg>
                    Settings
                </button>
            </div>
            <div class="quick-toggles">
                <div class="toggle-item">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                        <label class="form-check-label" for="pushNotifications">
                            <strong>Push Notifications</strong>
                            <small>Receive instant alerts</small>
                        </label>
                    </div>
                </div>
                <div class="toggle-item">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                        <label class="form-check-label" for="emailNotifications">
                            <strong>Email Notifications</strong>
                            <small>Get updates via email</small>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <ul class="nav nav-tabs notification-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all" type="button">
                    All <span class="badge bg-primary ms-1">12</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#announcements" type="button">
                    Announcements
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#alerts" type="button">
                    Alerts
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#updates" type="button">
                    Updates
                </button>
            </li>
        </ul>

        <!-- Mark Actions -->
        <div class="mark-actions mb-3">
            <button class="btn btn-sm btn-outline-primary" onclick="markAllAsRead()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Mark all as read
            </button>
            <button class="btn btn-sm btn-outline-secondary" onclick="clearAll()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
                Clear all
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- All Notifications -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <div class="notifications-list">
                    <!-- Unread Notification -->
                    <div class="notification-item unread" data-id="1">
                        <div class="notification-icon bg-danger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Emergency Alert Nearby</h6>
                            <p>Fire reported in Zone 3, Block 2. Stay alert and follow safety protocols.</p>
                            <div class="notification-meta">
                                <span class="notification-time">2 minutes ago</span>
                                <span class="notification-category">Alert</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-link" onclick="markAsRead(1)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(1)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Unread Announcement -->
                    <div class="notification-item unread" data-id="2">
                        <div class="notification-icon bg-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>New Barangay Announcement</h6>
                            <p>Community assembly meeting scheduled for October 15, 2024 at 2:00 PM. All residents are encouraged to attend.</p>
                            <div class="notification-meta">
                                <span class="notification-time">1 hour ago</span>
                                <span class="notification-category">Announcement</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-link" onclick="markAsRead(2)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(2)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Read Notification -->
                    <div class="notification-item" data-id="3">
                        <div class="notification-icon bg-success">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Resource Request Approved</h6>
                            <p>Your request for garden tools has been approved. Contact Pedro Santos to arrange pickup.</p>
                            <div class="notification-meta">
                                <span class="notification-time">3 hours ago</span>
                                <span class="notification-category">Update</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(3)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Weather Advisory -->
                    <div class="notification-item" data-id="4">
                        <div class="notification-icon bg-warning">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 16.9A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.9"></path>
                                <polyline points="13 11 9 17 15 17 11 23"></polyline>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Weather Advisory</h6>
                            <p>Heavy rainfall expected tomorrow. Prepare for possible flooding in low-lying areas.</p>
                            <div class="notification-meta">
                                <span class="notification-time">5 hours ago</span>
                                <span class="notification-category">Advisory</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(4)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Health Advisory -->
                    <div class="notification-item" data-id="5">
                        <div class="notification-icon bg-info">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Health Advisory - Free Vaccination</h6>
                            <p>Free flu vaccination available at the barangay health center on October 18-20. Bring your health card.</p>
                            <div class="notification-meta">
                                <span class="notification-time">1 day ago</span>
                                <span class="notification-category">Advisory</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(5)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- System Update -->
                    <div class="notification-item" data-id="6">
                        <div class="notification-icon bg-secondary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>System Update Available</h6>
                            <p>A new version of LocalLoop PH is available. Update now for the latest features and improvements.</p>
                            <div class="notification-meta">
                                <span class="notification-time">2 days ago</span>
                                <span class="notification-category">System</span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <button class="btn btn-sm btn-primary" onclick="updateApp()">Update</button>
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteNotification(6)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Announcements Only -->
            <div class="tab-pane fade" id="announcements" role="tabpanel">
                <div class="notifications-list">
                    <div class="notification-item unread">
                        <div class="notification-icon bg-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Community Assembly Meeting</h6>
                            <p>Scheduled for October 15, 2024 at 2:00 PM at the Barangay Hall.</p>
                            <div class="notification-meta">
                                <span class="notification-time">1 hour ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts Only -->
            <div class="tab-pane fade" id="alerts" role="tabpanel">
                <div class="notifications-list">
                    <div class="notification-item unread">
                        <div class="notification-icon bg-danger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Emergency Alert Nearby</h6>
                            <p>Fire reported in Zone 3, Block 2.</p>
                            <div class="notification-meta">
                                <span class="notification-time">2 minutes ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Updates Only -->
            <div class="tab-pane fade" id="updates" role="tabpanel">
                <div class="notifications-list">
                    <div class="notification-item">
                        <div class="notification-icon bg-success">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div class="notification-content">
                            <h6>Resource Request Approved</h6>
                            <p>Your request for garden tools has been approved.</p>
                            <div class="notification-meta">
                                <span class="notification-time">3 hours ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State (hidden by default) -->
        <div class="empty-state" style="display: none;">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <p>No notifications yet</p>
            <small>You'll see updates and announcements here</small>
        </div>
    </div>
</main>

<!-- Notification Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notification Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="settings-section">
                    <h6>Push Notifications</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="pushAnnouncements" checked>
                        <label class="form-check-label" for="pushAnnouncements">Announcements</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="pushAlerts" checked>
                        <label class="form-check-label" for="pushAlerts">Emergency Alerts</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="pushResources" checked>
                        <label class="form-check-label" for="pushResources">Resource Updates</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="pushSystem">
                        <label class="form-check-label" for="pushSystem">System Updates</label>
                    </div>
                </div>
                
                <div class="settings-section mt-4">
                    <h6>Email Notifications</h6>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="emailDaily" checked>
                        <label class="form-check-label" for="emailDaily">Daily Digest</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="emailWeekly">
                        <label class="form-check-label" for="emailWeekly">Weekly Summary</label>
                    </div>
                </div>

                <div class="settings-section mt-4">
                    <h6>Quiet Hours</h6>
                    <p class="small text-muted">Mute non-urgent notifications during these hours</p>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label small">From</label>
                            <input type="time" class="form-control" value="22:00">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">To</label>
                            <input type="time" class="form-control" value="07:00">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveSettings()">Save Settings</button>
            </div>
        </div>
    </div>
</div>

<script>
// ==================== NOTIFICATION FUNCTIONALITY ====================

// Request Push Notification Permission
function requestNotificationPermission() {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission().then(permission => {
            console.log('Notification permission:', permission);
            if (permission === 'granted') {
                showToast('Push notifications enabled!', 'success');
            }
        });
    }
}

// Check on page load
window.addEventListener('load', function() {
    if (document.getElementById('pushNotifications').checked) {
        requestNotificationPermission();
    }
});

// Toggle Push Notifications
document.getElementById('pushNotifications')?.addEventListener('change', function() {
    if (this.checked) {
        requestNotificationPermission();
    } else {
        showToast('Push notifications disabled', 'info');
    }
});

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

// Clear All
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
    const badge = document.querySelector('.notification-tabs .badge');
    if (badge) {
        badge.textContent = unreadCount;
        if (unreadCount === 0) {
            badge.style.display = 'none';
        } else {
            badge.style.display = 'inline-block';
        }
    }
}

// Check if Empty
function checkEmpty() {
    const hasNotifications = document.querySelectorAll('.notification-item').length > 0;
    const emptyState = document.querySelector('.empty-state');
    const tabContent = document.querySelector('.tab-content');
    
    if (!hasNotifications) {
        tabContent.style.display = 'none';
        emptyState.style.display = 'flex';
    }
}

// Save Settings
function saveSettings() {
    showToast('Settings saved successfully!', 'success');
    const modal = bootstrap.Modal.getInstance(document.getElementById('settingsModal'));
    modal.hide();
}

// Update App
function updateApp() {
    showToast('Checking for updates...', 'info');
    setTimeout(() => {
        showToast('You have the latest version!', 'success');
    }, 1500);
}

// Show Toast Notification
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Simulate Push Notification (for demo)
function simulatePushNotification() {
    if (Notification.permission === 'granted') {
        new Notification('LocalLoop PH', {
            body: 'You have a new announcement from your barangay',
            icon: '/path/to/icon.png',
            badge: '/path/to/badge.png'
        });
    }
}

// Haptic Feedback
document.querySelectorAll('.btn, .notification-item').forEach(element => {
    element.addEventListener('click', function() {
        if (navigator.vibrate) navigator.vibrate(10);
    });
});
</script>

<style>
/* Toast Notification */
.toast-notification {
    position: fixed;
    top: 80px;
    left: 50%;
    transform: translateX(-50%) translateY(-100px);
    padding: 12px 24px;
    border-radius: 8px;
    color: white;
    font-size: 14px;
    font-weight: 600;
    z-index: 9999;
    opacity: 0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.toast-notification.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

.toast-success {
    background: #10b981;
}

.toast-info {
    background: #3b82f6;
}

.toast-warning {
    background: #f59e0b;
}

@keyframes slideOut {
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}
</style>