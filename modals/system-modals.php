<!-- Add Admin Modal -->
<div id="addAdminModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Add New Admin</h3>
            <button class="modal-close" onclick="closeSystemModal('addAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" class="form-input" placeholder="Enter full name...">
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" class="form-input" placeholder="admin@localloop.ph">
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" class="form-input" placeholder="+63 XXX XXX XXXX">
            </div>
            
            <div class="form-group">
                <label>Role</label>
                <select class="form-input">
                    <option value="">Select role...</option>
                    <option value="super-admin">Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="moderator">Moderator</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Permissions</label>
                <div class="permission-checklist">
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-users"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Resident Management</div>
                            <div class="permission-desc">Manage resident profiles and verifications</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-box"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Resource Management</div>
                            <div class="permission-desc">Manage resource posts and exchanges</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Alert & Emergency</div>
                            <div class="permission-desc">Handle emergency alerts and dispatching</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-bullhorn"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Communication</div>
                            <div class="permission-desc">Post announcements and send notifications</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox">
                        <div class="permission-icon"><i class="fas fa-cog"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">System Configuration</div>
                            <div class="permission-desc">Access system settings and admin management</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Initial Password</label>
                <input type="password" class="form-input" placeholder="Enter initial password...">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('addAdminModal')">Cancel</button>
            <button class="btn-primary">Add Admin</button>
        </div>
    </div>
</div>

<!-- View Admin Modal -->
<div id="viewAdminModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Admin Account Details</h3>
            <button class="modal-close" onclick="closeSystemModal('viewAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Account Information</span>
                <div class="info-row">
                    <span class="info-label">Admin ID:</span>
                    <span class="info-value">ADM-00001</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">Admin User</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">admin@localloop.ph</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">+63 912 345 6789</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role:</span>
                    <span class="info-value"><span class="role-badge super-admin">Super Admin</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value"><span class="badge badge-success">Active</span></span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Account Activity</span>
                <div class="info-row">
                    <span class="info-label">Created:</span>
                    <span class="info-value">September 1, 2025</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Last Login:</span>
                    <span class="info-value">October 7, 2025 - 9:30 AM</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Actions:</span>
                    <span class="info-value">1,245</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Permissions</span>
                <div class="permission-checklist">
                    <div class="permission-item">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <div class="permission-label">
                            <div class="permission-title">Resident Management</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <div class="permission-label">
                            <div class="permission-title">Resource Management</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <div class="permission-label">
                            <div class="permission-title">Alert & Emergency</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <div class="permission-label">
                            <div class="permission-title">Communication</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <div class="permission-label">
                            <div class="permission-title">System Configuration</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('viewAdminModal')">Close</button>
            <button class="btn-primary" onclick="closeSystemModal('viewAdminModal'); editAdmin('ADM-00001')">Edit</button>
        </div>
    </div>
</div>

<!-- Edit Admin Modal -->
<div id="editAdminModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Edit Admin Account</h3>
            <button class="modal-close" onclick="closeSystemModal('editAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" class="form-input" value="Admin User">
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" class="form-input" value="admin@localloop.ph">
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" class="form-input" value="+63 912 345 6789">
            </div>
            
            <div class="form-group">
                <label>Role</label>
                <select class="form-input">
                    <option value="super-admin" selected>Super Admin</option>
                    <option value="admin">Admin</option>
                    <option value="moderator">Moderator</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Update Permissions</label>
                <div class="permission-checklist">
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-users"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Resident Management</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-box"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Resource Management</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Alert & Emergency</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-bullhorn"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">Communication</div>
                        </div>
                    </label>
                    
                    <label class="permission-item">
                        <input type="checkbox" checked>
                        <div class="permission-icon"><i class="fas fa-cog"></i></div>
                        <div class="permission-label">
                            <div class="permission-title">System Configuration</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('editAdminModal')">Cancel</button>
            <button class="btn-primary">Save Changes</button>
        </div>
    </div>
</div>

<!-- Deactivate Admin Modal -->
<div id="deactivateAdminModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Deactivate Admin Account</h3>
            <button class="modal-close" onclick="closeSystemModal('deactivateAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="warning-box">
                <strong>Deactivate Admin</strong>
                <p>Are you sure you want to deactivate admin account <strong id="deactivateAdminId"></strong>? This will revoke their access to the system.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Deactivation</label>
                <textarea class="form-input" rows="3" placeholder="Enter reason for deactivating this admin..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('deactivateAdminModal')">Cancel</button>
            <button class="btn-danger">Deactivate Account</button>
        </div>
    </div>
</div>

<!-- Delete Admin Modal -->
<div id="deleteAdminModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Delete Admin Account</h3>
            <button class="modal-close" onclick="closeSystemModal('deleteAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="danger-box">
                <strong>Permanent Deletion</strong>
                <p>Are you sure you want to permanently delete admin account <strong id="deleteAdminId"></strong>? This action cannot be undone.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Deletion</label>
                <textarea class="form-input" rows="3" placeholder="Enter reason for deleting this admin..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Type "DELETE" to confirm</label>
                <input type="text" class="form-input" placeholder="DELETE">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('deleteAdminModal')">Cancel</button>
            <button class="btn-danger">Delete Permanently</button>
        </div>
    </div>
</div>

<!-- Barangay Settings Modal -->
<div id="barangaySettingsModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Barangay Information & Settings</h3>
            <button class="modal-close" onclick="closeSystemModal('barangaySettingsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Barangay Name</label>
                <input type="text" class="form-input" value="Barangay 76-A">
            </div>
            
            <div class="form-group">
                <label>City/Municipality</label>
                <input type="text" class="form-input" value="Pasay City">
            </div>
            
            <div class="form-group">
                <label>Province</label>
                <input type="text" class="form-input" value="Metro Manila">
            </div>
            
            <div class="form-group">
                <label>Barangay Captain</label>
                <input type="text" class="form-input" value="Hon. Juan Dela Cruz">
            </div>
            
            <div class="form-group">
                <label>Contact Number</label>
                <input type="tel" class="form-input" value="+63 2 1234 5678">
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" class="form-input" value="barangay76a@pasay.gov.ph">
            </div>
            
            <div class="form-group">
                <label>Office Address</label>
                <textarea class="form-input" rows="2">123 Barangay Hall Street, Pasay City</textarea>
            </div>
            
            <div class="form-group">
                <label>Office Hours</label>
                <input type="text" class="form-input" value="Monday - Friday, 8:00 AM - 5:00 PM">
            </div>
            
            <div class="form-group">
                <label>Emergency Hotline</label>
                <input type="tel" class="form-input" value="911">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('barangaySettingsModal')">Cancel</button>
            <button class="btn-primary">Save Settings</button>
        </div>
    </div>
</div>

<!-- Backup Modal -->
<div id="backupModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Create System Backup</h3>
            <button class="modal-close" onclick="closeSystemModal('backupModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="security-info-box">
                <strong><i class="fas fa-shield-alt"></i> Backup Information</strong>
                <p>Create a complete backup of your system data. This includes all resident profiles, posts, announcements, and system configurations.</p>
            </div>
            
            <div class="form-group">
                <label>Backup Type</label>
                <div class="backup-options">
                    <label class="backup-option">
                        <input type="radio" name="backup-type" value="full" checked>
                        <div class="backup-option-icon"><i class="fas fa-database"></i></div>
                        <div class="backup-option-content">
                            <div class="backup-option-title">Full Backup</div>
                            <div class="backup-option-desc">Complete system backup including all data and configurations</div>
                        </div>
                    </label>
                    
                    <label class="backup-option">
                        <input type="radio" name="backup-type" value="partial">
                        <div class="backup-option-icon"><i class="fas fa-file-archive"></i></div>
                        <div class="backup-option-content">
                            <div class="backup-option-title">Partial Backup</div>
                            <div class="backup-option-desc">Select specific modules to backup</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Backup Name (Optional)</label>
                <input type="text" class="form-input" placeholder="e.g., Pre-Update Backup">
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Estimated Backup Size</span>
                <div class="system-stat-item">
                    <div class="system-stat-value">~45 MB</div>
                    <div class="system-stat-label">Total Size</div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('backupModal')">Cancel</button>
            <button class="btn-primary"><i class="fas fa-download"></i> Create Backup</button>
        </div>
    </div>
</div>

<!-- Export Data Modal -->
<div id="exportModal" class="modal-overlay">
    <div class="modal" style="max-width: 650px;">
        <div class="modal-header">
            <h3>Export System Data</h3>
            <button class="modal-close" onclick="closeSystemModal('exportModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Select Data to Export</label>
                <div class="data-module-selector">
                    <label class="data-module-item">
                        <input type="checkbox" checked>
                        <div class="data-module-icon"><i class="fas fa-users"></i></div>
                        <div class="data-module-label">Resident Data</div>
                    </label>
                    
                    <label class="data-module-item">
                        <input type="checkbox" checked>
                        <div class="data-module-icon"><i class="fas fa-box"></i></div>
                        <div class="data-module-label">Resource Posts</div>
                    </label>
                    
                    <label class="data-module-item">
                        <input type="checkbox" checked>
                        <div class="data-module-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="data-module-label">Alert History</div>
                    </label>
                    
                    <label class="data-module-item">
                        <input type="checkbox" checked>
                        <div class="data-module-icon"><i class="fas fa-bullhorn"></i></div>
                        <div class="data-module-label">Announcements</div>
                    </label>
                    
                    <label class="data-module-item">
                        <input type="checkbox">
                        <div class="data-module-icon"><i class="fas fa-history"></i></div>
                        <div class="data-module-label">Activity Logs</div>
                    </label>
                    
                    <label class="data-module-item">
                        <input type="checkbox">
                        <div class="data-module-icon"><i class="fas fa-user-shield"></i></div>
                        <div class="data-module-label">Admin Accounts</div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Export Format</label>
                <div class="export-format-grid">
                    <label class="export-format-option">
                        <input type="radio" name="export-format" value="csv" checked>
                        <div class="export-format-icon"><i class="fas fa-file-csv"></i></div>
                        <div class="export-format-label">CSV</div>
                    </label>
                    
                    <label class="export-format-option">
                        <input type="radio" name="export-format" value="excel">
                        <div class="export-format-icon"><i class="fas fa-file-excel"></i></div>
                        <div class="export-format-label">Excel</div>
                    </label>
                    
                    <label class="export-format-option">
                        <input type="radio" name="export-format" value="json">
                        <div class="export-format-icon"><i class="fas fa-file-code"></i></div>
                        <div class="export-format-label">JSON</div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Date Range</label>
                <div style="display: flex; gap: 12px;">
                    <input type="date" class="form-input" value="2025-09-07">
                    <input type="date" class="form-input" value="2025-10-07">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('exportModal')">Cancel</button>
            <button class="btn-primary"><i class="fas fa-file-export"></i> Export Data</button>
        </div>
    </div>
</div>

<!-- Restore Backup Modal -->
<div id="restoreBackupModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Restore System Backup</h3>
            <button class="modal-close" onclick="closeSystemModal('restoreBackupModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="danger-box">
                <strong>Warning: Data Restoration</strong>
                <p>Restoring backup <strong id="restoreBackupId"></strong> will replace all current data with the backup data. This action cannot be undone.</p>
            </div>
            
            <div class="security-info-box">
                <strong>Backup Information</strong>
                <ul>
                    <li>Current system data will be overwritten</li>
                    <li>A new backup of current data will be created automatically</li>
                    <li>System will be temporarily unavailable during restoration</li>
                </ul>
            </div>
            
            <div class="form-group">
                <label>Type "RESTORE" to confirm</label>
                <input type="text" class="form-input" placeholder="RESTORE">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('restoreBackupModal')">Cancel</button>
            <button class="btn-danger">Restore Backup</button>
        </div>
    </div>
</div>

<!-- View Activity Log Modal -->
<div id="viewActivityLogModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Activity Log Details</h3>
            <button class="modal-close" onclick="closeSystemModal('viewActivityLogModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Log Information</span>
                <div class="log-details-grid">
                    <div class="log-detail-item">
                        <div class="log-detail-label">Log ID</div>
                        <div class="log-detail-value">LOG-12345</div>
                    </div>
                    <div class="log-detail-item">
                        <div class="log-detail-label">Timestamp</div>
                        <div class="log-detail-value">2025-10-07 09:45 AM</div>
                    </div>
                    <div class="log-detail-item">
                        <div class="log-detail-label">User</div>
                        <div class="log-detail-value">Admin User</div>
                    </div>
                    <div class="log-detail-item">
                        <div class="log-detail-label">User ID</div>
                        <div class="log-detail-value">ADM-00001</div>
                    </div>
                    <div class="log-detail-item">
                        <div class="log-detail-label">Module</div>
                        <div class="log-detail-value">System Configuration</div>
                    </div>
                    <div class="log-detail-item">
                        <div class="log-detail-label">Status</div>
                        <div class="log-detail-value"><span class="status-badge success">Success</span></div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Action Details</span>
                <div class="alert-message-box">
                    <p><strong>Action:</strong> Updated barangay settings</p>
                    <p><strong>Description:</strong> Modified barangay contact information and office hours</p>
                    <p><strong>IP Address:</strong> 192.168.1.100</p>
                    <p><strong>Device:</strong> Chrome on Windows</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('viewActivityLogModal')">Close</button>
        </div>
    </div>
</div>

<!-- Full Activity Logs Modal -->
<div id="fullActivityLogsModal" class="modal-overlay">
    <div class="modal" style="max-width: 900px;">
        <div class="modal-header">
            <h3>System Activity Logs</h3>
            <button class="modal-close" onclick="closeSystemModal('fullActivityLogsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Filter by Date Range</label>
                <div style="display: flex; gap: 12px;">
                    <input type="date" class="form-input" value="2025-09-07">
                    <input type="date" class="form-input" value="2025-10-07">
                </div>
            </div>
            
            <div class="form-group">
                <label>Filter by Module</label>
                <select class="form-input">
                    <option value="all">All Modules</option>
                    <option value="resident">Resident Management</option>
                    <option value="resource">Resource Management</option>
                    <option value="alert">Alert & Emergency</option>
                    <option value="communication">Communication</option>
                    <option value="system">System Configuration</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Filter by User</label>
                <select class="form-input">
                    <option value="all">All Users</option>
                    <option value="ADM-00001">Admin User</option>
                    <option value="ADM-00002">Maria Santos</option>
                    <option value="ADM-00003">Juan Dela Cruz</option>
                    <option value="system">System</option>
                </select>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Activity Statistics</span>
                <div class="system-stats-grid">
                    <div class="system-stat-item">
                        <div class="system-stat-value">342</div>
                        <div class="system-stat-label">Total Activities</div>
                    </div>
                    <div class="system-stat-item">
                        <div class="system-stat-value">338</div>
                        <div class="system-stat-label">Successful</div>
                    </div>
                    <div class="system-stat-item">
                        <div class="system-stat-value">4</div>
                        <div class="system-stat-label">Failed</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeSystemModal('fullActivityLogsModal')">Close</button>
            <button class="btn-primary"><i class="fas fa-file-download"></i> Export Logs</button>
        </div>
    </div>
</div>