<div class="dashboard-content">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-bullhorn"></i></div>
            <div class="card-info">
                <h3 class="card-title">Total Announcements</h3>
                <p class="card-count">89</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-paper-plane"></i></div>
            <div class="card-info">
                <h3 class="card-title">Notifications Sent</h3>
                <p class="card-count">1,245</p>
            </div>
        </div>
        
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Urgent Messages</h3>
                <p class="card-count">12</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-eye"></i></div>
            <div class="card-info">
                <h3 class="card-title">Avg. Reach Rate</h3>
                <p class="card-count">87%</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-post-section">
        <button class="btn-primary btn-large" onclick="openPostAnnouncementModal()">
            <i class="fas fa-plus"></i> Post New Announcement
        </button>
        <button class="btn-warning btn-large" onclick="openBroadcastModal()">
            <i class="fas fa-broadcast-tower"></i> Broadcast Urgent Message
        </button>
        <button class="btn-secondary btn-large" onclick="openSendNotificationModal()">
            <i class="fas fa-bell"></i> Send Notification
        </button>
    </div>

    <!-- Announcements Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Recent Announcements</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Target Audience</th>
                    <th>Posted Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ANN-00145</td>
                    <td>Community Health Program</td>
                    <td><span class="category-badge health">Health</span></td>
                    <td>All Residents</td>
                    <td>2025-10-07</td>
                    <td><span class="badge badge-success">Published</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAnnouncement('ANN-00145')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAnnouncement('ANN-00145')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAnnouncementModal('ANN-00145')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ANN-00146</td>
                    <td>Road Closure Advisory</td>
                    <td><span class="category-badge traffic">Traffic</span></td>
                    <td>Barangay 76-A</td>
                    <td>2025-10-06</td>
                    <td><span class="badge badge-success">Published</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAnnouncement('ANN-00146')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAnnouncement('ANN-00146')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAnnouncementModal('ANN-00146')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ANN-00147</td>
                    <td>Barangay Assembly Meeting</td>
                    <td><span class="category-badge event">Event</span></td>
                    <td>All Residents</td>
                    <td>2025-10-05</td>
                    <td><span class="badge badge-success">Published</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAnnouncement('ANN-00147')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAnnouncement('ANN-00147')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAnnouncementModal('ANN-00147')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ANN-00148</td>
                    <td>Water Interruption Notice</td>
                    <td><span class="category-badge utility">Utility</span></td>
                    <td>Barangay 77</td>
                    <td>2025-10-05</td>
                    <td><span class="badge badge-alert">Urgent</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAnnouncement('ANN-00148')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAnnouncement('ANN-00148')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAnnouncementModal('ANN-00148')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ANN-00149</td>
                    <td>COVID-19 Vaccination Schedule</td>
                    <td><span class="category-badge health">Health</span></td>
                    <td>All Residents</td>
                    <td>2025-10-04</td>
                    <td><span class="badge badge-success">Published</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAnnouncement('ANN-00149')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAnnouncement('ANN-00149')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAnnouncementModal('ANN-00149')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Notification History -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Notification History</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Message</th>
                    <th>Type</th>
                    <th>Recipients</th>
                    <th>Sent Date</th>
                    <th>Delivery Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>NOT-00234</td>
                    <td>Community health program starts tomorrow</td>
                    <td><span class="notification-badge push">Push</span></td>
                    <td>1,234 users</td>
                    <td>2025-10-07 10:30 AM</td>
                    <td>
                        <div class="delivery-progress">
                            <div class="delivery-bar" style="width: 92%;"></div>
                            <span class="delivery-text">92%</span>
                        </div>
                    </td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewNotification('NOT-00234')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>NOT-00235</td>
                    <td>Road closure on Main Street tomorrow</td>
                    <td><span class="notification-badge sms">SMS</span></td>
                    <td>345 users</td>
                    <td>2025-10-06 03:15 PM</td>
                    <td>
                        <div class="delivery-progress">
                            <div class="delivery-bar" style="width: 88%;"></div>
                            <span class="delivery-text">88%</span>
                        </div>
                    </td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewNotification('NOT-00235')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>NOT-00236</td>
                    <td>Barangay assembly meeting reminder</td>
                    <td><span class="notification-badge email">Email</span></td>
                    <td>1,156 users</td>
                    <td>2025-10-05 09:00 AM</td>
                    <td>
                        <div class="delivery-progress">
                            <div class="delivery-bar" style="width: 95%;"></div>
                            <span class="delivery-text">95%</span>
                        </div>
                    </td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewNotification('NOT-00236')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Communication Functions
function openPostAnnouncementModal() {
    document.getElementById('postAnnouncementModal').classList.add('active');
}

function openBroadcastModal() {
    document.getElementById('broadcastModal').classList.add('active');
}

function openSendNotificationModal() {
    document.getElementById('sendNotificationModal').classList.add('active');
}

function viewAnnouncement(announcementId) {
    document.getElementById('viewAnnouncementModal').classList.add('active');
    console.log('Viewing announcement:', announcementId);
}

function editAnnouncement(announcementId) {
    document.getElementById('editAnnouncementModal').classList.add('active');
    console.log('Editing announcement:', announcementId);
}

function openDeleteAnnouncementModal(announcementId) {
    document.getElementById('deleteAnnouncementModal').classList.add('active');
    document.getElementById('deleteAnnouncementId').textContent = announcementId;
}

function viewNotification(notificationId) {
    document.getElementById('viewNotificationModal').classList.add('active');
    console.log('Viewing notification:', notificationId);
}

function closeCommunicationModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>