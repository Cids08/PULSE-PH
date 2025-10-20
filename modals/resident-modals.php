<!-- View Resident Modal -->
<div id="viewModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Resident Profile</h3>
            <button class="modal-close" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Personal Information</span>
                <div class="modal-value">
                    <strong>Name:</strong> Juan Dela Cruz<br>
                    <strong>Resident ID:</strong> RES-001234<br>
                    <strong>Email:</strong> juan.delacruz@email.com<br>
                    <strong>Phone:</strong> +63 912 345 6789<br>
                    <strong>Address:</strong> 123 Main Street, Barangay 76-A, Pasay City
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Verification Status</span>
                <div class="modal-value">
                    <span class="badge badge-success">Verified</span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Uploaded Documents</span>
                <div class="verification-docs">
                    <div class="doc-item">
                        <div class="doc-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="doc-name">Valid ID</div>
                        <button class="view-doc-btn">View</button>
                    </div>
                    <div class="doc-item">
                        <div class="doc-icon"><i class="fas fa-file-alt"></i></div>
                        <div class="doc-name">Proof of Address</div>
                        <button class="view-doc-btn">View</button>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Registration Date</span>
                <div class="modal-value">September 15, 2025</div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('viewModal')">Close</button>
        </div>
    </div>
</div>

<!-- Approve Verification Modal -->
<div id="approveModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Approve Verification</h3>
            <button class="modal-close" onclick="closeModal('approveModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to approve the verification request for resident <strong id="approveResidentId"></strong>?</p>
            <p style="margin-top: 12px; color: #6b7280; font-size: 14px;">This will grant the resident full access to the LocalLoop PH platform.</p>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('approveModal')">Cancel</button>
            <button class="btn-approve">Approve</button>
        </div>
    </div>
</div>

<!-- Reject Verification Modal -->
<div id="rejectModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Reject Verification</h3>
            <button class="modal-close" onclick="closeModal('rejectModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="warning-box">
                <strong>Warning</strong>
                <p>You are about to reject the verification request for resident <strong id="rejectResidentId"></strong>.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Rejection</label>
                <textarea class="form-input" rows="4" placeholder="Please provide a reason for rejecting this verification..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('rejectModal')">Cancel</button>
            <button class="btn-reject">Reject</button>
        </div>
    </div>
</div>

<!-- Flag User Modal -->
<div id="flagModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Flag User</h3>
            <button class="modal-close" onclick="closeModal('flagModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="warning-box">
                <strong>Flag User Account</strong>
                <p>You are about to flag resident <strong id="flagResidentId"></strong> for suspicious activity.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Flagging</label>
                <select class="form-input">
                    <option value="">Select a reason...</option>
                    <option value="suspicious">Suspicious Activity</option>
                    <option value="spam">Spam or Inappropriate Content</option>
                    <option value="violation">Community Guidelines Violation</option>
                    <option value="fraud">Potential Fraud</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Additional Notes</label>
                <textarea class="form-input" rows="3" placeholder="Provide additional details about why you're flagging this user..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('flagModal')">Cancel</button>
            <button class="btn-warning">Flag User</button>
        </div>
    </div>
</div>

<!-- Unflag User Modal -->
<div id="unflagModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Unflag User</h3>
            <button class="modal-close" onclick="closeModal('unflagModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to remove the flag from resident <strong id="unflagResidentId"></strong>?</p>
            <p style="margin-top: 12px; color: #6b7280; font-size: 14px;">This will restore normal account status.</p>
            
            <div class="form-group" style="margin-top: 20px;">
                <label>Resolution Notes</label>
                <textarea class="form-input" rows="3" placeholder="Explain why the flag is being removed..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('unflagModal')">Cancel</button>
            <button class="btn-approve">Unflag User</button>
        </div>
    </div>
</div>

<!-- Deactivate User Modal -->
<div id="deactivateModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Deactivate User</h3>
            <button class="modal-close" onclick="closeModal('deactivateModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="danger-box">
                <strong>Deactivate Account</strong>
                <p>You are about to deactivate the account for resident <strong id="deactivateResidentId"></strong>. This action will prevent the user from accessing the platform.</p>
            </div>
            
            <div class="form-group">
                <label>Reason for Deactivation</label>
                <select class="form-input">
                    <option value="">Select a reason...</option>
                    <option value="violation">Terms of Service Violation</option>
                    <option value="request">User Request</option>
                    <option value="inactive">Prolonged Inactivity</option>
                    <option value="security">Security Concerns</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Additional Details</label>
                <textarea class="form-input" rows="3" placeholder="Provide details about the deactivation..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal('deactivateModal')">Cancel</button>
            <button class="btn-danger">Deactivate Account</button>
        </div>
    </div>
</div>