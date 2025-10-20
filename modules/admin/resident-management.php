<div class="dashboard-content">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <div class="card-info">
                <h3 class="card-title">Total Residents</h3>
                <p class="card-count">1,234</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-check-circle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Verified Residents</h3>
                <p class="card-count">1,150</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-clock"></i></div>
            <div class="card-info">
                <h3 class="card-title">Pending Verification</h3>
                <p class="card-count">67</p>
            </div>
        </div>
        
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-flag"></i></div>
            <div class="card-info">
                <h3 class="card-title">Flagged Users</h3>
                <p class="card-count">17</p>
            </div>
        </div>
    </div>

    <!-- Residents Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Resident Profiles</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Resident ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Barangay</th>
                    <th>Status</th>
                    <th>Registered Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>RES-001234</td>
                    <td>Juan Dela Cruz</td>
                    <td>juan.delacruz@email.com</td>
                    <td>Barangay 76-A</td>
                    <td><span class="badge badge-success">Verified</span></td>
                    <td>2025-09-15</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResident('RES-001234')" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn flag-btn" onclick="openFlagModal('RES-001234')" title="Flag User">
                            <i class="fas fa-flag"></i>
                        </button>
                        <button class="action-btn deactivate-btn" onclick="openDeactivateModal('RES-001234')" title="Deactivate">
                            <i class="fas fa-ban"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>RES-001235</td>
                    <td>Maria Santos</td>
                    <td>maria.santos@email.com</td>
                    <td>Barangay 77</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>2025-10-05</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResident('RES-001235')" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn approve-btn" onclick="openApproveModal('RES-001235')" title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn reject-btn" onclick="openRejectModal('RES-001235')" title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>RES-001236</td>
                    <td>Pedro Reyes</td>
                    <td>pedro.reyes@email.com</td>
                    <td>Barangay 76-A</td>
                    <td><span class="badge badge-success">Verified</span></td>
                    <td>2025-09-28</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResident('RES-001236')" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn flag-btn" onclick="openFlagModal('RES-001236')" title="Flag User">
                            <i class="fas fa-flag"></i>
                        </button>
                        <button class="action-btn deactivate-btn" onclick="openDeactivateModal('RES-001236')" title="Deactivate">
                            <i class="fas fa-ban"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>RES-001237</td>
                    <td>Ana Garcia</td>
                    <td>ana.garcia@email.com</td>
                    <td>Barangay 78</td>
                    <td><span class="badge badge-alert">Flagged</span></td>
                    <td>2025-08-12</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResident('RES-001237')" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn unflag-btn" onclick="openUnflagModal('RES-001237')" title="Unflag User">
                            <i class="fas fa-flag-checkered"></i>
                        </button>
                        <button class="action-btn deactivate-btn" onclick="openDeactivateModal('RES-001237')" title="Deactivate">
                            <i class="fas fa-ban"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>RES-001238</td>
                    <td>Carlos Martinez</td>
                    <td>carlos.martinez@email.com</td>
                    <td>Barangay 77</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>2025-10-06</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResident('RES-001238')" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn approve-btn" onclick="openApproveModal('RES-001238')" title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn reject-btn" onclick="openRejectModal('RES-001238')" title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewResident(residentId) {
    document.getElementById('viewModal').classList.add('active');
    // Load resident data here
}

function openApproveModal(residentId) {
    document.getElementById('approveModal').classList.add('active');
    document.getElementById('approveResidentId').textContent = residentId;
}

function openRejectModal(residentId) {
    document.getElementById('rejectModal').classList.add('active');
    document.getElementById('rejectResidentId').textContent = residentId;
}

function openFlagModal(residentId) {
    document.getElementById('flagModal').classList.add('active');
    document.getElementById('flagResidentId').textContent = residentId;
}

function openUnflagModal(residentId) {
    document.getElementById('unflagModal').classList.add('active');
    document.getElementById('unflagResidentId').textContent = residentId;
}

function openDeactivateModal(residentId) {
    document.getElementById('deactivateModal').classList.add('active');
    document.getElementById('deactivateResidentId').textContent = residentId;
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>