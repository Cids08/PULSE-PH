<div class="dashboard-content">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-user-shield"></i></div>
            <div class="card-info">
                <h3 class="card-title">Admin Accounts</h3>
                <p class="card-count">5</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-database"></i></div>
            <div class="card-info">
                <h3 class="card-title">Last Backup</h3>
                <p class="card-count" style="font-size: 18px;">2 hrs ago</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-chart-line"></i></div>
            <div class="card-info">
                <h3 class="card-title">System Activity</h3>
                <p class="card-count">342</p>
            </div>
        </div>
        
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
            <div class="card-info">
                <h3 class="card-title">Security Status</h3>
                <p class="card-count" style="font-size: 18px;">Secure</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="system-quick-actions">
        <button class="system-action-card" onclick="openAddAdminModal()">
            <div class="system-action-icon"><i class="fas fa-user-plus"></i></div>
            <div class="system-action-label">Add Admin</div>
        </button>
        <button class="system-action-card" onclick="openBarangaySettingsModal()">
            <div class="system-action-icon"><i class="fas fa-cog"></i></div>
            <div class="system-action-label">Barangay Settings</div>
        </button>
        <button class="system-action-card" onclick="openBackupModal()">
            <div class="system-action-icon"><i class="fas fa-download"></i></div>
            <div class="system-action-label">Backup Data</div>
        </button>
        <button class="system-action-card" onclick="openExportModal()">
            <div class="system-action-icon"><i class="fas fa-file-export"></i></div>
            <div class="system-action-label">Export Data</div>
        </button>
    </div>

    <!-- Admin Accounts Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Admin Accounts</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Admin ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ADM-00001</td>
                    <td>Admin User</td>
                    <td>admin@localloop.ph</td>
                    <td><span class="role-badge super-admin">Super Admin</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>2025-10-07 09:30 AM</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAdmin('ADM-00001')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAdmin('ADM-00001')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ADM-00002</td>
                    <td>Maria Santos</td>
                    <td>maria.santos@localloop.ph</td>
                    <td><span class="role-badge admin">Admin</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>2025-10-07 08:15 AM</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAdmin('ADM-00002')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAdmin('ADM-00002')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn deactivate-btn" onclick="openDeactivateAdminModal('ADM-00002')" title="Deactivate">
                            <i class="fas fa-ban"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ADM-00003</td>
                    <td>Juan Dela Cruz</td>
                    <td>juan.delacruz@localloop.ph</td>
                    <td><span class="role-badge moderator">Moderator</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>2025-10-06 05:45 PM</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAdmin('ADM-00003')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editAdmin('ADM-00003')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn deactivate-btn" onclick="openDeactivateAdminModal('ADM-00003')" title="Deactivate">
                            <i class="fas fa-ban"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ADM-00004</td>
                    <td>Pedro Reyes</td>
                    <td>pedro.reyes@localloop.ph</td>
                    <td><span class="role-badge moderator">Moderator</span></td>
                    <td><span class="badge badge-pending">Inactive</span></td>
                    <td>2025-10-05 02:30 PM</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAdmin('ADM-00004')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn approve-btn" onclick="activateAdmin('ADM-00004')" title="Activate">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteAdminModal('ADM-00004')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- System Activity Logs -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>System Activity Logs</h3>
            <button class="btn-secondary btn-sm" onclick="openFullActivityLogsModal()">
                <i class="fas fa-list"></i> View All Logs
            </button>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2025-10-07 09:45 AM</td>
                    <td>Admin User</td>
                    <td>Updated barangay settings</td>
                    <td>System Configuration</td>
                    <td><span class="status-badge success">Success</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewActivityLog('LOG-12345')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>2025-10-07 09:30 AM</td>
                    <td>Maria Santos</td>
                    <td>Approved resident verification</td>
                    <td>Resident Management</td>
                    <td><span class="status-badge success">Success</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewActivityLog('LOG-12344')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>2025-10-07 09:15 AM</td>
                    <td>Juan Dela Cruz</td>
                    <td>Posted announcement</td>
                    <td>Communication</td>
                    <td><span class="status-badge success">Success</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewActivityLog('LOG-12343')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>2025-10-07 09:00 AM</td>
                    <td>System</td>
                    <td>Automated backup completed</td>
                    <td>System</td>
                    <td><span class="status-badge success">Success</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewActivityLog('LOG-12342')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>2025-10-07 08:45 AM</td>
                    <td>Admin User</td>
                    <td>Failed login attempt</td>
                    <td>Authentication</td>
                    <td><span class="status-badge failed">Failed</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewActivityLog('LOG-12341')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Backup History -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Backup History</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Backup ID</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Size</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>BKP-20251007-001</td>
                    <td>2025-10-07 09:00 AM</td>
                    <td><span class="backup-badge auto">Automated</span></td>
                    <td>45.2 MB</td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td>
                        <button class="action-btn download-btn" onclick="downloadBackup('BKP-20251007-001')" title="Download">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="action-btn restore-btn" onclick="openRestoreModal('BKP-20251007-001')" title="Restore">
                            <i class="fas fa-history"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>BKP-20251006-001</td>
                    <td>2025-10-06 09:00 AM</td>
                    <td><span class="backup-badge auto">Automated</span></td>
                    <td>44.8 MB</td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td>
                        <button class="action-btn download-btn" onclick="downloadBackup('BKP-20251006-001')" title="Download">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="action-btn restore-btn" onclick="openRestoreModal('BKP-20251006-001')" title="Restore">
                            <i class="fas fa-history"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>BKP-20251005-002</td>
                    <td>2025-10-05 03:30 PM</td>
                    <td><span class="backup-badge manual">Manual</span></td>
                    <td>44.5 MB</td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td>
                        <button class="action-btn download-btn" onclick="downloadBackup('BKP-20251005-002')" title="Download">
                            <i class="fas fa-download"></i>
                        </button>
                        <button class="action-btn restore-btn" onclick="openRestoreModal('BKP-20251005-002')" title="Restore">
                            <i class="fas fa-history"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// System Management Functions
function openAddAdminModal() {
    document.getElementById('addAdminModal').classList.add('active');
}

function openBarangaySettingsModal() {
    document.getElementById('barangaySettingsModal').classList.add('active');
}

function openBackupModal() {
    document.getElementById('backupModal').classList.add('active');
}

function openExportModal() {
    document.getElementById('exportModal').classList.add('active');
}

function viewAdmin(adminId) {
    document.getElementById('viewAdminModal').classList.add('active');
    console.log('Viewing admin:', adminId);
}

function editAdmin(adminId) {
    document.getElementById('editAdminModal').classList.add('active');
    console.log('Editing admin:', adminId);
}

function openDeactivateAdminModal(adminId) {
    document.getElementById('deactivateAdminModal').classList.add('active');
    document.getElementById('deactivateAdminId').textContent = adminId;
}

function activateAdmin(adminId) {
    if(confirm('Activate admin account ' + adminId + '?')) {
        console.log('Activating admin:', adminId);
    }
}

function openDeleteAdminModal(adminId) {
    document.getElementById('deleteAdminModal').classList.add('active');
    document.getElementById('deleteAdminId').textContent = adminId;
}

function viewActivityLog(logId) {
    document.getElementById('viewActivityLogModal').classList.add('active');
    console.log('Viewing activity log:', logId);
}

function openFullActivityLogsModal() {
    document.getElementById('fullActivityLogsModal').classList.add('active');
}

function downloadBackup(backupId) {
    console.log('Downloading backup:', backupId);
    alert('Backup download started: ' + backupId);
}

function openRestoreModal(backupId) {
    document.getElementById('restoreBackupModal').classList.add('active');
    document.getElementById('restoreBackupId').textContent = backupId;
}

function closeSystemModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>