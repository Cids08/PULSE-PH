// ===== Load Partials Function =====
async function loadPartial(containerId, filePath) {
    try {
        const response = await fetch(filePath);
        if (!response.ok) throw new Error(`Failed to load ${filePath}`);
        const html = await response.text();
        document.getElementById(containerId).innerHTML = html;
        return true;
    } catch (error) {
        console.error('Error loading partial:', error);
        return false;
    }
}

// ===== Initialize Application =====
async function initApp() {
    // Load all partials
    await loadPartial('sidebar-container', '../../partials/sidebar.html');
    await loadPartial('header-container', '../../partials/header.html');
    await loadPartial('footer-container', '../../partials/footer.html');
    await loadPartial('content-container', '../../modules/admin/dashboard.html');
    await loadPartial('modal-container', '../../modals/modal.html');
    
    // Initialize navigation after partials are loaded
    initNavigation();
    
    // Initialize sidebar toggle
    initSidebarToggle();
    
    // Initialize header functionality
    initHeader();
    
    // Initialize modal functionality
    initModal();
}

// ===== Navigation System =====
function initNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const pageTitle = document.getElementById('page-title');
    
    navLinks.forEach(link => {
        link.addEventListener('click', async (e) => {
            e.preventDefault();
            
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            link.classList.add('active');
            
            // Get section name
            const section = link.getAttribute('data-section');
            
            // Update page title
            const sectionTitles = {
                'dashboard': 'Dashboard',
                'residents': 'Resident Management',
                'resources': 'Resource Management',
                'alerts': 'Alert & Emergency',
                'communication': 'Communication & Announcements',
                'users': 'System Management',

            };
            
            pageTitle.textContent = sectionTitles[section] || 'Dashboard';
            
            // Load appropriate content
            if (section === 'dashboard') {
                await loadPartial('content-container', '../../modules/admin/dashboard.html');
            } else if (section === 'residents') {
                await loadPartial('content-container', '../../modules/admin/resident-management.html');
                // Load resident-specific modals
                if (!document.getElementById('resident-modal-container')) {
                    const modalContainer = document.createElement('div');
                    modalContainer.id = 'resident-modal-container';
                    document.body.appendChild(modalContainer);
                }
                await loadPartial('resident-modal-container', '../../modals/resident-modals.html');
            } else if (section === 'resources') {
                await loadPartial('content-container', '../../modules/admin/resource-management.html');
                // Load resource-specific modals
                if (!document.getElementById('resource-modal-container')) {
                    const modalContainer = document.createElement('div');
                    modalContainer.id = 'resource-modal-container';
                    document.body.appendChild(modalContainer);
                }
                await loadPartial('resource-modal-container', '../../modals/resource-modals.html');
            } else if (section === 'alerts') {
                await loadPartial('content-container', '../../modules/admin/alert-management.html');
                // Load alert-specific modals
                if (!document.getElementById('alert-modal-container')) {
                    const modalContainer = document.createElement('div');
                    modalContainer.id = 'alert-modal-container';
                    document.body.appendChild(modalContainer);
                }
                await loadPartial('alert-modal-container', '../../modals/alert-modals.html');
            } else if (section === 'communication') {
                await loadPartial('content-container', '../../modules/admin/communication-management.html');
                // Load communication-specific modals
                if (!document.getElementById('communication-modal-container')) {
                    const modalContainer = document.createElement('div');
                    modalContainer.id = 'communication-modal-container';
                    document.body.appendChild(modalContainer);
                }
                await loadPartial('communication-modal-container', '../../modals/communication-modals.html');
            } else if (section === 'users') {
                await loadPartial('content-container', '../../modules/admin/system-management.html');
                // Load system-specific modals
                if (!document.getElementById('system-modal-container')) {
                    const modalContainer = document.createElement('div');
                    modalContainer.id = 'system-modal-container';
                    document.body.appendChild(modalContainer);
                }
                await loadPartial('system-modal-container', '../../modals/system-modals.html');
            } else {
                // Placeholder for other sections
                document.getElementById('content-container').innerHTML = `
                    <div class="dashboard-content">
                        <div class="placeholder-content">
                            <h2 style="color: #6b7280; text-align: center; padding: 60px 20px;">
                                ${sectionTitles[section]} - Coming Soon
                            </h2>
                        </div>
                    </div>
                `;
            }
        });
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
                // In a real application, this would send data to a server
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
                alert('Logging out...');
                // Add your logout logic here
                // window.location.href = 'login.html';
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
    
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            
            // Update main content margin
            if (sidebar.classList.contains('collapsed')) {
                mainContent.style.marginLeft = '70px';
            } else {
                mainContent.style.marginLeft = '260px';
            }
        });
    }
}

// ===== Resident Management Modal Functions =====
// These functions are called from the resident management content
window.viewResident = function(residentId) {
    const modal = document.getElementById('viewModal');
    if (modal) {
        modal.classList.add('active');
        // Load resident data here - you can make an API call
        console.log('Viewing resident:', residentId);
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
    alert('Backup download started: ' + backupId);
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
document.addEventListener('DOMContentLoaded', async () => {
    await initApp();
    initSidebarAnimations();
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
    }
});