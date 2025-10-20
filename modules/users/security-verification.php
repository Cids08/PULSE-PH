<div class="dashboard-content security-verification-page">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
            <div class="card-info">
                <h3 class="card-title">Account Status</h3>
                <p class="card-count" style="font-size: 18px;">Verified</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-check-circle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Verification Date</h3>
                <p class="card-count" style="font-size: 16px;">Sep 15, 2025</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-lock"></i></div>
            <div class="card-info">
                <h3 class="card-title">Last Login</h3>
                <p class="card-count" style="font-size: 16px;">Today</p>
            </div>
        </div>
        
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-flag"></i></div>
            <div class="card-info">
                <h3 class="card-title">Reports</h3>
                <p class="card-count">0</p>
            </div>
        </div>
    </div>

    <!-- Security Settings Section -->
    <div class="table-container">
        <div class="table-header">
            <h3>Security Settings</h3>
        </div>
        <div class="security-settings">
            <!-- Password -->
            <div class="security-item">
                <div class="security-icon">
                    <i class="fas fa-key"></i>
                </div>
                <div class="security-info">
                    <h6>Password</h6>
                    <p>Change your password regularly to keep your account secure</p>
                </div>
                <button class="btn btn-primary btn-sm" onclick="openChangePasswordModal()">
                    Change Password
                </button>
            </div>

            <!-- Two-Factor Authentication -->
            <div class="security-item">
                <div class="security-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="security-info">
                    <h6>Two-Factor Authentication (2FA)</h6>
                    <p>Add an extra layer of security with OTP verification</p>
                    <span class="status-badge status-inactive">Not Enabled</span>
                </div>
                <button class="btn btn-success btn-sm" onclick="openEnable2FAModal()">
                    Enable 2FA
                </button>
            </div>

            <!-- Active Sessions -->
            <div class="security-item">
                <div class="security-icon">
                    <i class="fas fa-devices"></i>
                </div>
                <div class="security-info">
                    <h6>Active Sessions</h6>
                    <p>Manage your active login sessions across devices</p>
                </div>
                <button class="btn btn-outline-primary btn-sm" onclick="openSessionsModal()">
                    View Sessions
                </button>
            </div>

            <!-- Login History -->
            <div class="security-item">
                <div class="security-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="security-info">
                    <h6>Login History</h6>
                    <p>Review your recent login activity and locations</p>
                </div>
                <button class="btn btn-outline-primary btn-sm" onclick="openLoginHistoryModal()">
                    View History
                </button>
            </div>
        </div>
    </div>

    <!-- Verification Status -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Verification Status</h3>
        </div>
        <div class="verification-status">
            <div class="verification-item verified">
                <div class="verification-check">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="verification-content">
                    <h6>Identity Verification</h6>
                    <p>Your identity has been verified with valid government ID</p>
                    <small>Verified on: September 15, 2025</small>
                </div>
            </div>

            <div class="verification-item verified">
                <div class="verification-check">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="verification-content">
                    <h6>Phone Number Verification</h6>
                    <p>Your phone number has been verified via OTP</p>
                    <small>Verified on: September 15, 2025</small>
                </div>
            </div>

            <div class="verification-item pending">
                <div class="verification-check">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="verification-content">
                    <h6>Email Verification</h6>
                    <p>Confirm your email address to complete verification</p>
                    <button class="btn btn-sm btn-primary" onclick="sendVerificationEmail()">Send Link</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Suspicious User -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Safety Tools</h3>
        </div>
        <div class="safety-tools">
            <button class="safety-tool-btn" onclick="openReportUserModal()">
                <div class="tool-icon danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="tool-info">
                    <h6>Report Suspicious User</h6>
                    <p>Report inappropriate behavior or suspicious activity</p>
                </div>
                <i class="fas fa-chevron-right"></i>
            </button>

            <button class="safety-tool-btn" onclick="openBlockedUsersModal()">
                <div class="tool-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <div class="tool-info">
                    <h6>Blocked Users</h6>
                    <p>Manage users you have blocked</p>
                </div>
                <i class="fas fa-chevron-right"></i>
            </button>

            <button class="safety-tool-btn" onclick="openPrivacySettingsModal()">
                <div class="tool-icon">
                    <i class="fas fa-eye-slash"></i>
                </div>
                <div class="tool-info">
                    <h6>Privacy Settings</h6>
                    <p>Control who can see your information</p>
                </div>
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Your Reports -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Your Reports</h3>
        </div>
        <div class="reports-list">
            <div class="empty-message">
                <i class="fas fa-check-circle"></i>
                <p>You haven't filed any reports yet</p>
                <small>Report suspicious users to help keep the community safe</small>
            </div>
        </div>
    </div>
</div>

<script>
// Security & Verification Functions
function openChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.add('active');
}

function openEnable2FAModal() {
    document.getElementById('enable2FAModal').classList.add('active');
}

function openSessionsModal() {
    document.getElementById('sessionsModal').classList.add('active');
}

function openLoginHistoryModal() {
    document.getElementById('loginHistoryModal').classList.add('active');
}

function sendVerificationEmail() {
    showToast('Verification email sent successfully', 'success');
}

function openReportUserModal() {
    document.getElementById('reportUserModal').classList.add('active');
}

function openBlockedUsersModal() {
    document.getElementById('blockedUsersModal').classList.add('active');
}

function openPrivacySettingsModal() {
    document.getElementById('privacySettingsModal').classList.add('active');
}

function closeSecurityModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>