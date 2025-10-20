<!-- View Post Modal -->
<div id="viewPostModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Post Details</h3>
            <button class="modal-close" onclick="closeResourceModal('viewPostModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="post-image-container">
                <div class="post-image-placeholder"><i class="fas fa-image"></i></div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Item/Service Information</span>
                <div class="info-row">
                    <span class="info-label">Item Name:</span>
                    <span class="info-value">Electric Fan</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Category:</span>
                    <span class="info-value"><span class="category-tag">Appliances</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Condition:</span>
                    <span class="info-value">Good</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value"><span class="badge badge-success">Active</span></span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Description</span>
                <div class="post-description">
                    This is a gently used electric fan in good working condition. Perfect for cooling small to medium-sized rooms. Available for sharing with community members.
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Posted By</span>
                <div class="user-info-display">
                    <div class="user-avatar-small">JD</div>
                    <div class="user-details-display">
                        <div class="user-name-display">Juan Dela Cruz</div>
                        <div class="user-email-display">juan.delacruz@email.com</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Post Information</span>
                <div class="info-row">
                    <span class="info-label">Post ID:</span>
                    <span class="info-value">POST-00145</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date Posted:</span>
                    <span class="info-value">October 5, 2025</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Views:</span>
                    <span class="info-value">45</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Interests:</span>
                    <span class="info-value">12</span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('viewPostModal')">Close</button>
        </div>
    </div>
</div>

<!-- Edit Post Modal -->
<div id="editPostModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Post</h3>
            <button class="modal-close" onclick="closeResourceModal('editPostModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Item/Service Name</label>
                <input type="text" class="form-input" value="Electric Fan">
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select class="form-input">
                    <option>Appliances</option>
                    <option>Books & Media</option>
                    <option>Services</option>
                    <option>Tools & Equipment</option>
                    <option>Others</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea class="form-input" rows="4">This is a gently used electric fan in good working condition.</textarea>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select class="form-input">
                    <option>Active</option>
                    <option>Inactive</option>
                    <option>Pending</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('editPostModal')">Cancel</button>
            <button class="btn-primary">Save Changes</button>
        </div>
    </div>
</div>

<!-- Approve Post Modal -->
<div id="approvePostModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Approve Post</h3>
            <button class="modal-close" onclick="closeResourceModal('approvePostModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to approve post <strong id="approvePostId"></strong>?</p>
            <p style="margin-top: 12px; color: #6b7280; font-size: 14px;">This will make the post visible to all community members.</p>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('approvePostModal')">Cancel</button>
            <button class="btn-approve">Approve Post</button>
        </div>
    </div>
</div>

<!-- Reject Post Modal -->
<div id="rejectPostModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Reject Post</h3>
            <button class="modal-close" onclick="closeResourceModal('rejectPostModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="warning-box">
                <strong>Warning</strong>
                <p>You are about to reject post <strong id="rejectPostId"></strong>.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Rejection</label>
                <select class="form-input">
                    <option value="">Select a reason...</option>
                    <option value="incomplete">Incomplete Information</option>
                    <option value="inappropriate">Inappropriate Content</option>
                    <option value="duplicate">Duplicate Post</option>
                    <option value="violation">Community Guidelines Violation</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Additional Notes</label>
                <textarea class="form-input" rows="3" placeholder="Provide additional details..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('rejectPostModal')">Cancel</button>
            <button class="btn-reject">Reject Post</button>
        </div>
    </div>
</div>

<!-- Delete Post Modal -->
<div id="deletePostModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Remove Post</h3>
            <button class="modal-close" onclick="closeResourceModal('deletePostModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="danger-box">
                <strong>Remove Post</strong>
                <p>You are about to permanently remove post <strong id="deletePostId"></strong>. This action cannot be undone.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Removal</label>
                <select class="form-input">
                    <option value="">Select a reason...</option>
                    <option value="inappropriate">Inappropriate Content</option>
                    <option value="spam">Spam</option>
                    <option value="violation">Policy Violation</option>
                    <option value="request">User Request</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Additional Details</label>
                <textarea class="form-input" rows="3" placeholder="Provide details about the removal..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('deletePostModal')">Cancel</button>
            <button class="btn-danger">Remove Post</button>
        </div>
    </div>
</div>

<!-- Review Flagged Post Modal -->
<div id="reviewFlagModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Review Flagged Post</h3>
            <button class="modal-close" onclick="closeResourceModal('reviewFlagModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="flag-reasons">
                <strong>Flagged By Community Members:</strong>
                <ul>
                    <li>Inappropriate content (2 reports)</li>
                    <li>Misleading information (1 report)</li>
                </ul>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Post ID</span>
                <div class="modal-value"><strong id="flaggedPostId"></strong></div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Action</span>
                <p style="font-size: 14px; color: #6b7280; margin-top: 8px;">
                    Review the post content and decide whether to keep it active, remove it, or contact the poster for modifications.
                </p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('reviewFlagModal')">Dismiss Flag</button>
            <button class="btn-warning" onclick="closeResourceModal('reviewFlagModal'); viewResourcePost('POST-00148')">View Post</button>
            <button class="btn-danger" onclick="closeResourceModal('reviewFlagModal'); openDeleteModal('POST-00148')">Remove Post</button>
        </div>
    </div>
</div>

<!-- View Exchange Modal -->
<div id="viewExchangeModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Exchange Details</h3>
            <button class="modal-close" onclick="closeResourceModal('viewExchangeModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Exchange Information</span>
                <div class="info-row">
                    <span class="info-label">Exchange ID:</span>
                    <span class="info-value">EXC-00234</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Item/Service:</span>
                    <span class="info-value">Electric Fan</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value"><span class="badge badge-warning">In Progress</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Started:</span>
                    <span class="info-value">October 5, 2025</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Provider</span>
                <div class="user-info-display">
                    <div class="user-avatar-small">JD</div>
                    <div class="user-details-display">
                        <div class="user-name-display">Juan Dela Cruz</div>
                        <div class="user-email-display">Barangay 76-A</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Requester</span>
                <div class="user-info-display">
                    <div class="user-avatar-small">RS</div>
                    <div class="user-details-display">
                        <div class="user-name-display">Rosa Santos</div>
                        <div class="user-email-display">Barangay 77</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Exchange Timeline</span>
                <div class="exchange-timeline">
                    <div class="timeline-item">
                        <div class="timeline-date">October 5, 2025 - 9:30 AM</div>
                        <div class="timeline-content">Exchange request initiated by Rosa Santos</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">October 5, 2025 - 10:15 AM</div>
                        <div class="timeline-content">Request accepted by Juan Dela Cruz</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">October 5, 2025 - 2:30 PM</div>
                        <div class="timeline-content">Meeting scheduled for October 6, 2025</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">October 6, 2025 - 3:00 PM</div>
                        <div class="timeline-content">Exchange in progress</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('viewExchangeModal')">Close</button>
        </div>
    </div>
</div>

<!-- Monitor Exchange Modal -->
<div id="monitorExchangeModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Monitor Exchange</h3>
            <button class="modal-close" onclick="closeResourceModal('monitorExchangeModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Exchange Status</span>
                <div class="info-row">
                    <span class="info-label">Exchange ID:</span>
                    <span class="info-value"><strong id="monitorExchangeId"></strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Current Status:</span>
                    <span class="info-value"><span class="badge badge-warning">In Progress</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Duration:</span>
                    <span class="info-value">2 days</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Actions</span>
                <p style="font-size: 14px; color: #6b7280; margin: 12px 0;">
                    Monitor this exchange for any issues or disputes. You can mark it as completed, flag for review, or cancel if necessary.
                </p>
                
                <div class="modal-action-group">
                    <button class="btn-approve btn-sm">
                        <i class="fas fa-check"></i> Mark Complete
                    </button>
                    <button class="btn-warning btn-sm">
                        <i class="fas fa-flag"></i> Flag for Review
                    </button>
                    <button class="btn-danger btn-sm">
                        <i class="fas fa-ban"></i> Cancel Exchange
                    </button>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Admin Notes</span>
                <textarea class="form-input" rows="3" placeholder="Add any monitoring notes or observations..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('monitorExchangeModal')">Close</button>
            <button class="btn-primary">Save Notes</button>
        </div>
    </div>
</div>

<!-- Exchange Statistics Modal -->
<div id="statsModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Sharing Statistics</h3>
            <button class="modal-close" onclick="closeResourceModal('statsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Overall Platform Statistics</span>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value">456</div>
                        <div class="stat-label">Total Posts</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">342</div>
                        <div class="stat-label">Active Listings</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">234</div>
                        <div class="stat-label">Completed Exchanges</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">86</div>
                        <div class="stat-label">Ongoing Exchanges</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Category Breakdown</span>
                <div class="info-row">
                    <span class="info-label">Appliances:</span>
                    <span class="info-value">125 posts</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Services:</span>
                    <span class="info-value">98 posts</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Books & Media:</span>
                    <span class="info-value">87 posts</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tools & Equipment:</span>
                    <span class="info-value">76 posts</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Others:</span>
                    <span class="info-value">70 posts</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Monthly Activity</span>
                <div class="info-row">
                    <span class="info-label">New Posts (This Month):</span>
                    <span class="info-value">45</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Completed Exchanges:</span>
                    <span class="info-value">32</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Active Users:</span>
                    <span class="info-value">156</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Success Rate:</span>
                    <span class="info-value">94%</span>
                </div>
            </div>
            
            <div class="success-box">
                <strong>Platform Performance</strong>
                <p>The resource sharing platform is performing well with high engagement and successful exchanges.</p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeResourceModal('statsModal')">Close</button>
            <button class="btn-primary"><i class="fas fa-download"></i> Export Report</button>
        </div>
    </div>
</div>