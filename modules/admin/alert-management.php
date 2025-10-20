<div class="dashboard-content">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Active Alerts</h3>
                <p class="card-count">3</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-clock"></i></div>
            <div class="card-info">
                <h3 class="card-title">Pending Response</h3>
                <p class="card-count">8</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-check-circle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Resolved Today</h3>
                <p class="card-count">12</p>
            </div>
        </div>
        
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-history"></i></div>
            <div class="card-info">
                <h3 class="card-title">Total Alerts (30 Days)</h3>
                <p class="card-count">145</p>
            </div>
        </div>
    </div>

    <!-- Active Alerts Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Active Emergency Alerts</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Alert ID</th>
                    <th>Type</th>
                    <th>Sender</th>
                    <th>Location</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="alert-row-critical">
                    <td>ALR-00234</td>
                    <td><span class="alert-type-badge critical">Medical Emergency</span></td>
                    <td>Juan Dela Cruz</td>
                    <td>Barangay 76-A</td>
                    <td>2 mins ago</td>
                    <td><span class="badge badge-alert">Active</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00234')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00234')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn dispatch-btn" onclick="openDispatchModal('ALR-00234')" title="Dispatch Help">
                            <i class="fas fa-ambulance"></i>
                        </button>
                    </td>
                </tr>
                <tr class="alert-row-high">
                    <td>ALR-00235</td>
                    <td><span class="alert-type-badge high">Fire</span></td>
                    <td>Maria Santos</td>
                    <td>Barangay 77</td>
                    <td>5 mins ago</td>
                    <td><span class="badge badge-alert">Active</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00235')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00235')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn dispatch-btn" onclick="openDispatchModal('ALR-00235')" title="Dispatch Help">
                            <i class="fas fa-fire-extinguisher"></i>
                        </button>
                    </td>
                </tr>
                <tr class="alert-row-medium">
                    <td>ALR-00236</td>
                    <td><span class="alert-type-badge medium">Security Threat</span></td>
                    <td>Pedro Reyes</td>
                    <td>Barangay 76-A</td>
                    <td>8 mins ago</td>
                    <td><span class="badge badge-alert">Active</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00236')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00236')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn dispatch-btn" onclick="openDispatchModal('ALR-00236')" title="Dispatch Help">
                            <i class="fas fa-shield-alt"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pending Response Table -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Pending Response</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Alert ID</th>
                    <th>Type</th>
                    <th>Sender</th>
                    <th>Location</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ALR-00237</td>
                    <td><span class="alert-type-badge low">Utility Issue</span></td>
                    <td>Ana Garcia</td>
                    <td>Barangay 78</td>
                    <td>15 mins ago</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00237')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00237')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn resolve-btn" onclick="openResolveModal('ALR-00237')" title="Mark Resolved">
                            <i class="fas fa-check"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ALR-00238</td>
                    <td><span class="alert-type-badge medium">Accident</span></td>
                    <td>Carlos Martinez</td>
                    <td>Barangay 77</td>
                    <td>22 mins ago</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00238')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00238')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn resolve-btn" onclick="openResolveModal('ALR-00238')" title="Mark Resolved">
                            <i class="fas fa-check"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ALR-00239</td>
                    <td><span class="alert-type-badge low">Weather Alert</span></td>
                    <td>Linda Cruz</td>
                    <td>Barangay 76-A</td>
                    <td>30 mins ago</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlert('ALR-00239')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn respond-btn" onclick="openRespondModal('ALR-00239')" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <button class="action-btn resolve-btn" onclick="openResolveModal('ALR-00239')" title="Mark Resolved">
                            <i class="fas fa-check"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Alert History -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Alert History</h3>
            <button class="btn-secondary btn-sm" onclick="viewFullHistory()">
                <i class="fas fa-history"></i> View Full History
            </button>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Alert ID</th>
                    <th>Type</th>
                    <th>Sender</th>
                    <th>Date & Time</th>
                    <th>Response Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ALR-00233</td>
                    <td><span class="alert-type-badge high">Medical Emergency</span></td>
                    <td>Roberto Flores</td>
                    <td>2025-10-07 10:30 AM</td>
                    <td>3 mins</td>
                    <td><span class="badge badge-success">Resolved</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlertHistory('ALR-00233')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ALR-00232</td>
                    <td><span class="alert-type-badge medium">Flood</span></td>
                    <td>Elena Ramos</td>
                    <td>2025-10-07 09:15 AM</td>
                    <td>5 mins</td>
                    <td><span class="badge badge-success">Resolved</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlertHistory('ALR-00232')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>ALR-00231</td>
                    <td><span class="alert-type-badge low">Power Outage</span></td>
                    <td>Miguel Torres</td>
                    <td>2025-10-07 08:45 AM</td>
                    <td>7 mins</td>
                    <td><span class="badge badge-success">Resolved</span></td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewAlertHistory('ALR-00231')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Alert Functions
function viewAlert(alertId) {
    document.getElementById('viewAlertModal').classList.add('active');
    console.log('Viewing alert:', alertId);
}

function openRespondModal(alertId) {
    document.getElementById('respondModal').classList.add('active');
    document.getElementById('respondAlertId').textContent = alertId;
}

function openDispatchModal(alertId) {
    document.getElementById('dispatchModal').classList.add('active');
    document.getElementById('dispatchAlertId').textContent = alertId;
}

function openResolveModal(alertId) {
    document.getElementById('resolveModal').classList.add('active');
    document.getElementById('resolveAlertId').textContent = alertId;
}

function viewAlertHistory(alertId) {
    document.getElementById('historyModal').classList.add('active');
    console.log('Viewing alert history:', alertId);
}

function viewFullHistory() {
    document.getElementById('fullHistoryModal').classList.add('active');
}

function closeAlertModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>