<!-- Change Password Modal -->
<div id="changePasswordModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Change Password</h3>
            <button class="modal-close" onclick="closeSecurityModal('changePasswordModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" class="form-input" placeholder="Enter current password">
            </div>
            
            <div class="form-group">
                <label>New Password</label>
                <input type="password" class="form-input" placeholder="Enter new password">
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" class="form-input" placeholder="Confirm new password">
            </div>
            
            <div class="password-requirements">
                <h6>Password Requirements:</h6>
                <ul>
                    <li>At least 8 characters</li>
                    <li>Uppercase and lowercase letters</li>
                    <li>Numbers and special characters</li>
                </ul>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeSecurityModal('changePasswordModal')">Cancel</button>
            <button class="btn btn-primary">Change Password</button>
        </div>
    </div>
</div>

<!-- Enable 2FA Modal -->
<div id="enable2FAModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Enable Two-Factor Authentication</h3>
            <button class="modal-close" onclick="closeSecurityModal('enable2FAModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p>Two-factor authentication adds an extra layer of security to your account by requiring a code from your phone in addition to your password.</p>
            </div>
            
            <h6 style="margin-top: 20px;">Step 1: Scan QR Code</h6>
            <div class="qr-code-container">
                <div style="width: 150px; height: 150px; background: #f3f4f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 16px 0;">
                    <p style="color: #9ca3af;">QR Code Here</p>
                </div>
                <p style="font-size: 12px; color: #6b7280;">Scan this with Google Authenticator, Microsoft Authenticator, or similar apps</p>
            </div>
            
            <h6 style="margin-top: 20px;">Step 2: Verify Code</h6>
            <div class="form-group">
                <label>Enter 6-digit code from authenticator</label>
                <input type="text" class="form-input" placeholder="000000" maxlength="6">
            </div>
            
            <h6 style="margin-top: 20px;">Backup Codes</h6>
            <p style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">Save these backup codes in a safe place. You can use them to access your account if you lose your authenticator.</p>
            <div class="backup-codes">
                <code>ABC-123-DEF</code>
                <code>GHI-456-JKL</code>
                <code>MNO-789-PQR</code>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeSecurityModal('enable2FAModal')">Cancel</button>
            <button class="btn btn-primary">Enable 2FA</button>
        </div>
    </div>
</div>

<!-- Active Sessions Modal -->
<div id="sessionsModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Active Sessions</h3>
            <button class="modal-close" onclick="closeSecurityModal('sessionsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="sessions-list">
                <div class="session-item current">
                    <div class="session-info">
                        <div class="device-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="session-details">
                            <h6>iPhone 13</h6>
                            <p>Chrome on iOS</p>
                            <small>Location: Pasay City, PH</small>
                            <small class="session-time">Current Session • Last active now</small>
                        </div>
                    </div>
                </div>
                
                <div class="session-item">
                    <div class="session-info">
                        <div class="device-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <div class="session-details">
                            <h6>MacBook Pro</h6>
                            <p>Chrome on macOS</p>
                            <small>Location: Pasay City, PH</small>
                            <small>Last active 2 hours ago</small>
                        </div>
                    </div>
                    <button class="btn btn-outline-danger btn-sm">Logout</button>
                </div>
                
                <div class="session-item">
                    <div class="session-info">
                        <div class="device-icon">
                            <i class="fas fa-tablet-alt"></i>
                        </div>
                        <div class="session-details">
                            <h6>iPad Air</h6>
                            <p>Safari on iOS</p>
                            <small>Location: Pasay City, PH</small>
                            <small>Last active 1 day ago</small>
                        </div>
                    </div>
                    <button class="btn btn-outline-danger btn-sm">Logout</button>
                </div>
            </div>
            
            <button class="btn btn-outline-danger btn-block" style="margin-top: 20px;">Logout All Other Sessions</button>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeSecurityModal('sessionsModal')">Close</button>
        </div>
    </div>
</div>

<!-- Login History Modal -->
<div id="loginHistoryModal" class="modal-overlay">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Login History</h3>
            <button class="modal-close" onclick="closeSecurityModal('loginHistoryModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="login-history">
                <div class="history-item">
                    <div class="history-time">
                        <strong>Today</strong>
                        <small>10:30 AM</small>
                    </div>
                    <div class="history-details">
                        <p><strong>Successful login</strong></p>
                        <small>iPhone 13 • Chrome on iOS</small>
                        <small>📍 Pasay City, PH</small>
                    </div>
                </div>
                
                <div class="history-item">
                    <div class="history-time">
                        <strong>Yesterday</strong>
                        <small>3:45 PM</small>
                    </div>
                    <div class="history-details">
                        <p><strong>Successful login</strong></p>
                        <small>MacBook Pro • Chrome on macOS</small>
                        <small>📍 Pasay City, PH</small>
                    </div>
                </div>
                
                <div class="history-item">
                    <div class="history-time">
                        <strong>2 days ago</strong>
                        <small>8:20 AM</small>
                    </div>
                    <div class="history-details">
                        <p><strong>Failed login attempt</strong></p>
                        <small>Unknown device</small>
                        <small>📍 Manila, PH</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">