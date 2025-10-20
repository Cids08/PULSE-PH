<!-- Post Announcement Modal -->
<div id="postAnnouncementModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Post New Announcement</h3>
            <button class="modal-close" onclick="closeCommunicationModal('postAnnouncementModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Announcement Title</label>
                <input type="text" class="form-input" placeholder="Enter announcement title...">
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select class="form-input">
                    <option value="">Select category...</option>
                    <option value="health">Health</option>
                    <option value="traffic">Traffic</option>
                    <option value="event">Event</option>
                    <option value="utility">Utility</option>
                    <option value="safety">Safety</option>
                    <option value="general">General</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Content</label>
                <div class="editor-toolbar">
                    <button class="editor-btn"><i class="fas fa-bold"></i></button>
                    <button class="editor-btn"><i class="fas fa-italic"></i></button>
                    <button class="editor-btn"><i class="fas fa-underline"></i></button>
                    <button class="editor-btn"><i class="fas fa-list-ul"></i></button>
                    <button class="editor-btn"><i class="fas fa-list-ol"></i></button>
                    <button class="editor-btn"><i class="fas fa-link"></i></button>
                    <button class="editor-btn"><i class="fas fa-image"></i></button>
                </div>
                <div class="editor-content" contenteditable="true">
                    Type your announcement here...
                </div>
            </div>
            
            <div class="form-group">
                <label>Target Audience</label>
                <div class="audience-selector">
                    <label class="audience-option">
                        <input type="checkbox" value="all" checked>
                        <div class="audience-icon"><i class="fas fa-users"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">All Residents</div>
                            <div class="audience-count">1,234 users</div>
                        </div>
                    </label>
                    
                    <label class="audience-option">
                        <input type="checkbox" value="barangay76a">
                        <div class="audience-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">Barangay 76-A</div>
                            <div class="audience-count">456 users</div>
                        </div>
                    </label>
                    
                    <label class="audience-option">
                        <input type="checkbox" value="barangay77">
                        <div class="audience-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">Barangay 77</div>
                            <div class="audience-count">389 users</div>
                        </div>
                    </label>
                    
                    <label class="audience-option">
                        <input type="checkbox" value="barangay78">
                        <div class="audience-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">Barangay 78</div>
                            <div class="audience-count">389 users</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" style="margin-right: 8px;">
                    Send push notification to selected audience
                </label>
            </div>
            
            <div class="form-group">
                <label>Schedule (Optional)</label>
                <input type="datetime-local" class="form-input">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('postAnnouncementModal')">Cancel</button>
            <button class="btn-secondary">Save as Draft</button>
            <button class="btn-primary">Publish Now</button>
        </div>
    </div>
</div>

<!-- Broadcast Urgent Message Modal -->
<div id="broadcastModal" class="modal-overlay">
    <div class="modal" style="max-width: 650px;">
        <div class="modal-header">
            <h3>Broadcast Urgent Message</h3>
            <button class="modal-close" onclick="closeCommunicationModal('broadcastModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="broadcast-alert-box">
                <strong><i class="fas fa-exclamation-triangle"></i> Urgent Broadcast</strong>
                <p>This message will be sent immediately to all selected recipients via multiple channels.</p>
            </div>
            
            <div class="form-group">
                <label>Priority Level</label>
                <div class="broadcast-priority">
                    <label class="priority-option critical">
                        <input type="radio" name="priority" value="critical">
                        <div style="font-size: 32px; color: #ef4444;"><i class="fas fa-exclamation-circle"></i></div>
                        <div class="priority-label">Critical</div>
                    </label>
                    
                    <label class="priority-option high">
                        <input type="radio" name="priority" value="high" checked>
                        <div style="font-size: 32px; color: #f59e0b;"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="priority-label">High</div>
                    </label>
                    
                    <label class="priority-option normal">
                        <input type="radio" name="priority" value="normal">
                        <div style="font-size: 32px; color: #3b82f6;"><i class="fas fa-info-circle"></i></div>
                        <div class="priority-label">Normal</div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Message Title</label>
                <input type="text" class="form-input" placeholder="e.g., Emergency Alert: Typhoon Warning">
            </div>
            
            <div class="form-group">
                <label>Message Content</label>
                <textarea class="form-input" rows="4" placeholder="Enter urgent message here..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Broadcast To</label>
                <div class="audience-selector">
                    <label class="audience-option">
                        <input type="checkbox" value="all" checked>
                        <div class="audience-icon"><i class="fas fa-users"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">All Residents</div>
                            <div class="audience-count">1,234 users</div>
                        </div>
                    </label>
                    
                    <label class="audience-option">
                        <input type="checkbox" value="specific">
                        <div class="audience-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="audience-label">
                            <div class="audience-title">Specific Barangay</div>
                            <div class="audience-count">Select areas</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Delivery Channels</label>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" checked>
                        <i class="fas fa-mobile-alt"></i> Push Notification
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" checked>
                        <i class="fas fa-sms"></i> SMS
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('broadcastModal')">Cancel</button>
            <button class="btn-danger">Broadcast Now</button>
        </div>
    </div>
</div>

<!-- Send Notification Modal -->
<div id="sendNotificationModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Send Notification</h3>
            <button class="modal-close" onclick="closeCommunicationModal('sendNotificationModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Notification Type</label>
                <div class="notification-type-selector">
                    <label class="notification-type-option">
                        <input type="radio" name="notif-type" value="push" checked>
                        <div class="notification-type-content">
                            <div class="notification-type-icon"><i class="fas fa-mobile-alt"></i></div>
                            <div class="notification-type-title">Push Notification</div>
                            <div class="notification-type-desc">In-app notification</div>
                        </div>
                    </label>
                    
                    <label class="notification-type-option">
                        <input type="radio" name="notif-type" value="sms">
                        <div class="notification-type-content">
                            <div class="notification-type-icon"><i class="fas fa-sms"></i></div>
                            <div class="notification-type-title">SMS</div>
                            <div class="notification-type-desc">Text message</div>
                        </div>
                    </label>
                    
                    <label class="notification-type-option">
                        <input type="radio" name="notif-type" value="email">
                        <div class="notification-type-content">
                            <div class="notification-type-icon"><i class="fas fa-envelope"></i></div>
                            <div class="notification-type-title">Email</div>
                            <div class="notification-type-desc">Email message</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Message Title</label>
                <input type="text" class="form-input" placeholder="Enter notification title...">
            </div>
            
            <div class="form-group">
                <label>Message Content</label>
                <textarea class="form-input" rows="3" placeholder="Enter message content..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Recipients</label>
                <select class="form-input">
                    <option value="all">All Residents (1,234 users)</option>
                    <option value="barangay76a">Barangay 76-A (456 users)</option>
                    <option value="barangay77">Barangay 77 (389 users)</option>
                    <option value="barangay78">Barangay 78 (389 users)</option>
                    <option value="verified">Verified Residents Only (1,150 users)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Action Link (Optional)</label>
                <input type="url" class="form-input" placeholder="https://...">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('sendNotificationModal')">Cancel</button>
            <button class="btn-primary">Send Notification</button>
        </div>
    </div>
</div>

<!-- View Announcement Modal -->
<div id="viewAnnouncementModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Announcement Details</h3>
            <button class="modal-close" onclick="closeCommunicationModal('viewAnnouncementModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="announcement-preview">
                <div class="announcement-preview-header">
                    <div>
                        <div class="announcement-preview-title">Community Health Program</div>
                        <span class="category-badge health">Health</span>
                    </div>
                    <span class="badge badge-success">Published</span>
                </div>
                <div class="announcement-preview-meta">
                    <span><i class="fas fa-calendar"></i> October 7, 2025</span>
                    <span><i class="fas fa-user"></i> Admin User</span>
                    <span><i class="fas fa-users"></i> All Residents</span>
                </div>
                <div class="announcement-preview-content">
                    <p>The Barangay Health Center will be conducting a free health screening program for all residents. Services include blood pressure monitoring, blood sugar testing, and general health consultation.</p>
                    <p><strong>Schedule:</strong> October 15-17, 2025<br>
                    <strong>Time:</strong> 8:00 AM - 5:00 PM<br>
                    <strong>Venue:</strong> Barangay Health Center</p>
                    <p>Please bring a valid ID for registration. For more information, contact the Barangay Health Office.</p>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Engagement Statistics</span>
                <div class="communication-stats">
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">1,087</div>
                        <div class="comm-stat-label">Views</div>
                    </div>
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">234</div>
                        <div class="comm-stat-label">Shares</div>
                    </div>
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">88%</div>
                        <div class="comm-stat-label">Reach Rate</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('viewAnnouncementModal')">Close</button>
            <button class="btn-primary" onclick="closeCommunicationModal('viewAnnouncementModal'); editAnnouncement('ANN-00145')">Edit</button>
        </div>
    </div>
</div>

<!-- Edit Announcement Modal -->
<div id="editAnnouncementModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Edit Announcement</h3>
            <button class="modal-close" onclick="closeCommunicationModal('editAnnouncementModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Announcement Title</label>
                <input type="text" class="form-input" value="Community Health Program">
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select class="form-input">
                    <option value="health" selected>Health</option>
                    <option value="traffic">Traffic</option>
                    <option value="event">Event</option>
                    <option value="utility">Utility</option>
                    <option value="safety">Safety</option>
                    <option value="general">General</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Content</label>
                <textarea class="form-input" rows="8">The Barangay Health Center will be conducting a free health screening program...</textarea>
            </div>
            
            <div class="form-group">
                <label>Target Audience</label>
                <select class="form-input">
                    <option value="all" selected>All Residents</option>
                    <option value="barangay76a">Barangay 76-A</option>
                    <option value="barangay77">Barangay 77</option>
                    <option value="barangay78">Barangay 78</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('editAnnouncementModal')">Cancel</button>
            <button class="btn-primary">Save Changes</button>
        </div>
    </div>
</div>

<!-- Delete Announcement Modal -->
<div id="deleteAnnouncementModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Delete Announcement</h3>
            <button class="modal-close" onclick="closeCommunicationModal('deleteAnnouncementModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="danger-box">
                <strong>Delete Announcement</strong>
                <p>Are you sure you want to delete announcement <strong id="deleteAnnouncementId"></strong>? This action cannot be undone.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Deletion (Optional)</label>
                <textarea class="form-input" rows="3" placeholder="Enter reason for deleting this announcement..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('deleteAnnouncementModal')">Cancel</button>
            <button class="btn-danger">Delete Announcement</button>
        </div>
    </div>
</div>

<!-- View Notification Modal -->
<div id="viewNotificationModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Notification Details</h3>
            <button class="modal-close" onclick="closeCommunicationModal('viewNotificationModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Notification Information</span>
                <div class="info-row">
                    <span class="info-label">ID:</span>
                    <span class="info-value">NOT-00234</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Type:</span>
                    <span class="info-value"><span class="notification-badge push">Push</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Sent:</span>
                    <span class="info-value">October 7, 2025 - 10:30 AM</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Recipients:</span>
                    <span class="info-value">1,234 users</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Message</span>
                <div class="alert-message-box">
                    <p>Community health program starts tomorrow. Free health screening for all residents at the Barangay Health Center.</p>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Delivery Statistics</span>
                <div class="communication-stats">
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">1,134</div>
                        <div class="comm-stat-label">Delivered</div>
                    </div>
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">987</div>
                        <div class="comm-stat-label">Opened</div>
                    </div>
                    <div class="comm-stat-item">
                        <div class="comm-stat-value">92%</div>
                        <div class="comm-stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeCommunicationModal('viewNotificationModal')">Close</button>
        </div>
    </div>
</div>