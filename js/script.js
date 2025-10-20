// ===== Initialize Application =====
function initApp() {
    // Initialize navigation
    initNavigation();
    
    // Initialize sidebar toggle
    initSidebarToggle();
    
    // Initialize header functionality
    initHeader();
    
    // Initialize modal functionality
    initModal();
    
    // Initialize sidebar animations
    initSidebarAnimations();
    
    // Initialize tooltips
    initTooltips();
}

// ===== Navigation System =====
function initNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const currentSection = new URLSearchParams(window.location.search).get('section') || 'dashboard';
    
    // Set active class based on current section
    navLinks.forEach(link => {
        const section = link.getAttribute('data-section');
        if (section === currentSection) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// ===== Modal System =====
function initModal() {
    const addAnnouncementBtn = document.getElementById('add-announcement-btn');
    const modal = document.getElementById('announcement-modal');
    const closeModalBtn = document.getElementById('close-modal');
    const cancelModalBtn = document.getElementById('cancel-modal');
    const submitBtn = document.getElementById('submit-announcement');
    const form = document.getElementById('announcement-form');
    
    // Open modal
    if (addAnnouncementBtn) {
        addAnnouncementBtn.addEventListener('click', () => {
            modal.classList.add('active');
        });
    }
    
    // Close modal function
    const closeModal = () => {
        if (modal) modal.classList.remove('active');
        if (form) form.reset();
    };
    
    // Close modal on close button
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }
    
    // Close modal on cancel button
    if (cancelModalBtn) {
        cancelModalBtn.addEventListener('click', closeModal);
    }
    
    // Close modal on overlay click
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }
    
    // Handle form submission
    if (submitBtn) {
        submitBtn.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Get form values
            const title = document.getElementById('announcement-title').value;
            const category = document.getElementById('announcement-category').value;
            const message = document.getElementById('announcement-message').value;
            const date = document.getElementById('announcement-date').value;
            
            // Validate form
            if (title && category && message && date) {
                // In a real application, this would send data to a server via AJAX
                console.log('Announcement Data:', {
                    title,
                    category,
                    message,
                    date
                });
                
                // Show success message (you can enhance this)
                alert('Announcement posted successfully!');
                
                // Close modal and reset form
                closeModal();
                
                // Optionally reload the page to show new data
                // window.location.reload();
            } else {
                alert('Please fill in all fields');
            }
        });
    }
}

// ===== Header System =====
function initHeader() {
    const messagesBtn = document.getElementById('messages-btn');
    const notificationsBtn = document.getElementById('notifications-btn');
    const logoutBtn = document.getElementById('sidebar-logout-btn');
    
    // Handle messages button
    if (messagesBtn) {
        messagesBtn.addEventListener('click', () => {
            alert('Messages feature coming soon!');
        });
    }
    
    // Handle notifications button
    if (notificationsBtn) {
        notificationsBtn.addEventListener('click', () => {
            alert('Notifications feature coming soon!');
        });
    }
    
    // Handle logout from sidebar
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            if (confirm('Are you sure you want to logout?')) {
                // Redirect to logout.php
                window.location.href = '../../logout.php';
            }
        });
    }
}

// ===== Smooth Sidebar Animation on Hover =====
function initSidebarAnimations() {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(4px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
}

// ===== Sidebar Toggle =====
function initSidebarToggle() {
    const toggleBtn = document.getElementById('toggle-sidebar');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content');
    
    console.log('Toggle Button:', toggleBtn);
    console.log('Sidebar:', sidebar);
    console.log('Main Content:', mainContent);
    
    if (toggleBtn && sidebar) {
        // Check localStorage for saved state
        const savedState = localStorage.getItem('sidebarCollapsed');
        if (savedState === 'true') {
            sidebar.classList.add('collapsed');
            sidebar.setAttribute('data-collapsed', 'true');
            if (mainContent) {
                mainContent.style.marginLeft = '70px';
            }
        }
        
        toggleBtn.addEventListener('click', () => {
            console.log('Toggle clicked!');
            const isCollapsed = sidebar.classList.toggle('collapsed');
            sidebar.setAttribute('data-collapsed', isCollapsed);
            
            console.log('Is collapsed:', isCollapsed);
            
            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', isCollapsed);
            
            // Update main content margin
            if (mainContent) {
                if (isCollapsed) {
                    mainContent.style.marginLeft = '70px';
                } else {
                    mainContent.style.marginLeft = '260px';
                }
            }
            
            // Add transition effect
            sidebar.style.transition = 'all 0.3s ease';
            if (mainContent) {
                mainContent.style.transition = 'margin-left 0.3s ease';
            }
        });
        
        // Tooltip for collapsed state
        initTooltips();
    } else {
        console.error('Sidebar toggle elements not found!');
    }
}

// ===== Initialize Tooltips for Collapsed Sidebar =====
function initTooltips() {
    const sidebar = document.getElementById('sidebar');
    const navLinks = sidebar.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const navText = link.querySelector('.nav-text');
        if (navText) {
            const tooltipText = navText.textContent.trim();
            link.setAttribute('data-tooltip', tooltipText);
        }
    });
    
    // Admin info tooltip
    const adminDetails = sidebar.querySelector('.admin-details');
    if (adminDetails) {
        const adminInfo = sidebar.querySelector('.admin-info');
        const adminName = adminDetails.querySelector('.admin-name')?.textContent.trim();
        const adminRole = adminDetails.querySelector('.admin-role')?.textContent.trim();
        if (adminInfo && adminName && adminRole) {
            adminInfo.setAttribute('data-tooltip', `${adminName}\n${adminRole}`);
        }
    }
}

// ===== Resident Management Modal Functions =====
window.viewResident = function(residentId) {
    const modal = document.getElementById('viewModal');
    if (modal) {
        modal.classList.add('active');
        // Load resident data here - you can make an AJAX call
        console.log('Viewing resident:', residentId);
        // Example AJAX call (uncomment and modify as needed):
        // fetch(`../../api/get-resident.php?id=${residentId}`)
        //     .then(response => response.json())
        //     .then(data => {
        //         // Populate modal with data
        //     });
    }
}

window.openApproveModal = function(residentId) {
    const modal = document.getElementById('approveModal');
    const idElement = document.getElementById('approveResidentId');
    if (modal && idElement) {
        idElement.textContent = residentId;
        modal.classList.add('active');
    }
}

window.openRejectModal = function(residentId) {
    const modal = document.getElementById('rejectModal');
    const idElement = document.getElementById('rejectResidentId');
    if (modal && idElement) {
        idElement.textContent = residentId;
        modal.classList.add('active');
    }
}

window.openFlagModal = function(residentId) {
    const modal = document.getElementById('flagModal');
    const idElement = document.getElementById('flagResidentId');
    if (modal && idElement) {
        idElement.textContent = residentId;
        modal.classList.add('active');
    }
}

window.openUnflagModal = function(residentId) {
    const modal = document.getElementById('unflagModal');
    const idElement = document.getElementById('unflagResidentId');
    if (modal && idElement) {
        idElement.textContent = residentId;
        modal.classList.add('active');
    }
}

window.openDeactivateModal = function(residentId) {
    const modal = document.getElementById('deactivateModal');
    const idElement = document.getElementById('deactivateResidentId');
    if (modal && idElement) {
        idElement.textContent = residentId;
        modal.classList.add('active');
    }
}

window.closeModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// ===== Resource Management Modal Functions =====
window.viewResourcePost = function(postId) {
    const modal = document.getElementById('viewPostModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing resource post:', postId);
    }
}

window.editResourcePost = function(postId) {
    const modal = document.getElementById('editPostModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Editing resource post:', postId);
    }
}

window.openApprovePostModal = function(postId) {
    const modal = document.getElementById('approvePostModal');
    const idElement = document.getElementById('approvePostId');
    if (modal && idElement) {
        idElement.textContent = postId;
        modal.classList.add('active');
    }
}

window.openRejectPostModal = function(postId) {
    const modal = document.getElementById('rejectPostModal');
    const idElement = document.getElementById('rejectPostId');
    if (modal && idElement) {
        idElement.textContent = postId;
        modal.classList.add('active');
    }
}

window.openDeleteModal = function(postId) {
    const modal = document.getElementById('deletePostModal');
    const idElement = document.getElementById('deletePostId');
    if (modal && idElement) {
        idElement.textContent = postId;
        modal.classList.add('active');
    }
}

window.openReviewFlagModal = function(postId) {
    const modal = document.getElementById('reviewFlagModal');
    const idElement = document.getElementById('flaggedPostId');
    if (modal && idElement) {
        idElement.textContent = postId;
        modal.classList.add('active');
    }
}

window.viewExchange = function(exchangeId) {
    const modal = document.getElementById('viewExchangeModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing exchange:', exchangeId);
    }
}

window.openMonitorModal = function(exchangeId) {
    const modal = document.getElementById('monitorExchangeModal');
    const idElement = document.getElementById('monitorExchangeId');
    if (modal && idElement) {
        idElement.textContent = exchangeId;
        modal.classList.add('active');
    }
}

window.viewExchangeStats = function(exchangeId) {
    const modal = document.getElementById('statsModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing stats for:', exchangeId);
    }
}

window.closeResourceModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// ===== Alert Management Modal Functions =====
window.viewAlert = function(alertId) {
    const modal = document.getElementById('viewAlertModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing alert:', alertId);
    }
}

window.openRespondModal = function(alertId) {
    const modal = document.getElementById('respondModal');
    const idElement = document.getElementById('respondAlertId');
    if (modal && idElement) {
        idElement.textContent = alertId;
        modal.classList.add('active');
    }
}

window.openDispatchModal = function(alertId) {
    const modal = document.getElementById('dispatchModal');
    const idElement = document.getElementById('dispatchAlertId');
    if (modal && idElement) {
        idElement.textContent = alertId;
        modal.classList.add('active');
    }
}

window.openResolveModal = function(alertId) {
    const modal = document.getElementById('resolveModal');
    const idElement = document.getElementById('resolveAlertId');
    if (modal && idElement) {
        idElement.textContent = alertId;
        modal.classList.add('active');
    }
}

window.viewAlertHistory = function(alertId) {
    const modal = document.getElementById('historyModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing alert history:', alertId);
    }
}

window.viewFullHistory = function() {
    const modal = document.getElementById('fullHistoryModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.closeAlertModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// ===== Communication Management Modal Functions =====
window.openPostAnnouncementModal = function() {
    const modal = document.getElementById('postAnnouncementModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.openBroadcastModal = function() {
    const modal = document.getElementById('broadcastModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.openSendNotificationModal = function() {
    const modal = document.getElementById('sendNotificationModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.viewAnnouncement = function(announcementId) {
    const modal = document.getElementById('viewAnnouncementModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing announcement:', announcementId);
    }
}

window.editAnnouncement = function(announcementId) {
    const modal = document.getElementById('editAnnouncementModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Editing announcement:', announcementId);
    }
}

window.openDeleteAnnouncementModal = function(announcementId) {
    const modal = document.getElementById('deleteAnnouncementModal');
    const idElement = document.getElementById('deleteAnnouncementId');
    if (modal && idElement) {
        idElement.textContent = announcementId;
        modal.classList.add('active');
    }
}

window.viewNotification = function(notificationId) {
    const modal = document.getElementById('viewNotificationModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing notification:', notificationId);
    }
}

window.closeCommunicationModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// ===== System Management Modal Functions =====
window.openAddAdminModal = function() {
    const modal = document.getElementById('addAdminModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.openBarangaySettingsModal = function() {
    const modal = document.getElementById('barangaySettingsModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.openBackupModal = function() {
    const modal = document.getElementById('backupModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.openExportModal = function() {
    const modal = document.getElementById('exportModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.viewAdmin = function(adminId) {
    const modal = document.getElementById('viewAdminModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing admin:', adminId);
    }
}

window.editAdmin = function(adminId) {
    const modal = document.getElementById('editAdminModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Editing admin:', adminId);
    }
}

window.openDeactivateAdminModal = function(adminId) {
    const modal = document.getElementById('deactivateAdminModal');
    const idElement = document.getElementById('deactivateAdminId');
    if (modal && idElement) {
        idElement.textContent = adminId;
        modal.classList.add('active');
    }
}

window.activateAdmin = function(adminId) {
    if(confirm('Activate admin account ' + adminId + '?')) {
        console.log('Activating admin:', adminId);
        // Add AJAX call to activate admin
        // window.location.href = `../../api/activate-admin.php?id=${adminId}`;
    }
}

window.openDeleteAdminModal = function(adminId) {
    const modal = document.getElementById('deleteAdminModal');
    const idElement = document.getElementById('deleteAdminId');
    if (modal && idElement) {
        idElement.textContent = adminId;
        modal.classList.add('active');
    }
}

window.viewActivityLog = function(logId) {
    const modal = document.getElementById('viewActivityLogModal');
    if (modal) {
        modal.classList.add('active');
        console.log('Viewing activity log:', logId);
    }
}

window.openFullActivityLogsModal = function() {
    const modal = document.getElementById('fullActivityLogsModal');
    if (modal) {
        modal.classList.add('active');
    }
}

window.downloadBackup = function(backupId) {
    console.log('Downloading backup:', backupId);
    // Redirect to download script
    window.location.href = `../../api/download-backup.php?id=${backupId}`;
}

window.openRestoreModal = function(backupId) {
    const modal = document.getElementById('restoreBackupModal');
    const idElement = document.getElementById('restoreBackupId');
    if (modal && idElement) {
        idElement.textContent = backupId;
        modal.classList.add('active');
    }
}

window.closeSystemModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// ===== Initialize when DOM is ready =====
document.addEventListener('DOMContentLoaded', () => {
    initApp();
});

// ===== Handle ESC key to close modal =====
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        // Close announcement modal
        const announcementModal = document.getElementById('announcement-modal');
        if (announcementModal && announcementModal.classList.contains('active')) {
            announcementModal.classList.remove('active');
            const form = document.getElementById('announcement-form');
            if (form) form.reset();
        }
        
        // Close any resident modals
        const modals = ['viewModal', 'approveModal', 'rejectModal', 'flagModal', 'unflagModal', 'deactivateModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && modal.classList.contains('active')) {
                modal.classList.remove('active');
            }
        });
        
        // Close any resource modals
        const resourceModals = ['viewPostModal', 'editPostModal', 'approvePostModal', 'rejectPostModal', 
                                'deletePostModal', 'reviewFlagModal', 'viewExchangeModal', 'monitorExchangeModal', 'statsModal'];
        resourceModals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && modal.classList.contains('active')) {
                modal.classList.remove('active');
            }
        });
        
        // Close any alert modals
        const alertModals = ['viewAlertModal', 'respondModal', 'dispatchModal', 'resolveModal', 'historyModal', 'fullHistoryModal'];
        alertModals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && modal.classList.contains('active')) {
                modal.classList.remove('active');
            }
        });
        
        // Close any communication modals
        const communicationModals = ['postAnnouncementModal', 'broadcastModal', 'sendNotificationModal', 
                                      'viewAnnouncementModal', 'editAnnouncementModal', 'deleteAnnouncementModal', 'viewNotificationModal'];
        communicationModals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && modal.classList.contains('active')) {
                modal.classList.remove('active');
            }
        });
        
        // Close any system modals
        const systemModals = ['addAdminModal', 'barangaySettingsModal', 'backupModal', 'exportModal', 
                              'viewAdminModal', 'editAdminModal', 'deactivateAdminModal', 'deleteAdminModal',
                              'viewActivityLogModal', 'fullActivityLogsModal', 'restoreBackupModal'];
        systemModals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && modal.classList.contains('active')) {
                modal.classList.remove('active');
            }
        });
    }
});