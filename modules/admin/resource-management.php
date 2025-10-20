<div class="dashboard-content">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card card-blue">
            <div class="card-icon"><i class="fas fa-box"></i></div>
            <div class="card-info">
                <h3 class="card-title">Total Posts</h3>
                <p class="card-count">456</p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon"><i class="fas fa-check-circle"></i></div>
            <div class="card-info">
                <h3 class="card-title">Active Listings</h3>
                <p class="card-count">342</p>
            </div>
        </div>
        
        <div class="card card-pending">
            <div class="card-icon"><i class="fas fa-clock"></i></div>
            <div class="card-info">
                <h3 class="card-title">Pending Approval</h3>
                <p class="card-count">28</p>
            </div>
        </div>
        
        <div class="card card-red">
            <div class="card-icon"><i class="fas fa-exchange-alt"></i></div>
            <div class="card-info">
                <h3 class="card-title">Ongoing Exchanges</h3>
                <p class="card-count">86</p>
            </div>
        </div>
    </div>

    <!-- Resource Posts Table -->
    <div class="table-container">
        <div class="table-header">
            <h3>Resource Posts</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Post ID</th>
                    <th>Item/Service</th>
                    <th>Posted By</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date Posted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>POST-00145</td>
                    <td>Electric Fan</td>
                    <td>Juan Dela Cruz</td>
                    <td>Appliances</td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>2025-10-05</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResourcePost('POST-00145')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editResourcePost('POST-00145')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteModal('POST-00145')" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>POST-00146</td>
                    <td>Math Tutoring Services</td>
                    <td>Maria Santos</td>
                    <td>Services</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>2025-10-06</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResourcePost('POST-00146')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn approve-btn" onclick="openApprovePostModal('POST-00146')" title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn reject-btn" onclick="openRejectPostModal('POST-00146')" title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>POST-00147</td>
                    <td>Rice Cooker</td>
                    <td>Pedro Reyes</td>
                    <td>Appliances</td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>2025-10-04</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResourcePost('POST-00147')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editResourcePost('POST-00147')" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteModal('POST-00147')" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>POST-00148</td>
                    <td>Children's Books</td>
                    <td>Ana Garcia</td>
                    <td>Books & Media</td>
                    <td><span class="badge badge-alert">Flagged</span></td>
                    <td>2025-10-03</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResourcePost('POST-00148')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn flag-btn" onclick="openReviewFlagModal('POST-00148')" title="Review Flag">
                            <i class="fas fa-flag"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="openDeleteModal('POST-00148')" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>POST-00149</td>
                    <td>Laptop Repair Service</td>
                    <td>Carlos Martinez</td>
                    <td>Services</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                    <td>2025-10-07</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewResourcePost('POST-00149')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn approve-btn" onclick="openApprovePostModal('POST-00149')" title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn reject-btn" onclick="openRejectPostModal('POST-00149')" title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Ongoing Exchanges Table -->
    <div class="table-container" style="margin-top: 32px;">
        <div class="table-header">
            <h3>Ongoing Exchanges</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Exchange ID</th>
                    <th>Item/Service</th>
                    <th>Provider</th>
                    <th>Requester</th>
                    <th>Status</th>
                    <th>Started</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>EXC-00234</td>
                    <td>Electric Fan</td>
                    <td>Juan Dela Cruz</td>
                    <td>Rosa Santos</td>
                    <td><span class="badge badge-warning">In Progress</span></td>
                    <td>2025-10-05</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewExchange('EXC-00234')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn monitor-btn" onclick="openMonitorModal('EXC-00234')" title="Monitor">
                            <i class="fas fa-clipboard-check"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>EXC-00235</td>
                    <td>Math Tutoring</td>
                    <td>Maria Santos</td>
                    <td>Pedro Reyes</td>
                    <td><span class="badge badge-warning">In Progress</span></td>
                    <td>2025-10-04</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewExchange('EXC-00235')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn monitor-btn" onclick="openMonitorModal('EXC-00235')" title="Monitor">
                            <i class="fas fa-clipboard-check"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>EXC-00236</td>
                    <td>Rice Cooker</td>
                    <td>Pedro Reyes</td>
                    <td>Ana Garcia</td>
                    <td><span class="badge badge-success">Completed</span></td>
                    <td>2025-09-28</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewExchange('EXC-00236')" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn stats-btn" onclick="viewExchangeStats('EXC-00236')" title="View Stats">
                            <i class="fas fa-chart-bar"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Resource Post Functions
function viewResourcePost(postId) {
    document.getElementById('viewPostModal').classList.add('active');
    console.log('Viewing post:', postId);
}

function editResourcePost(postId) {
    document.getElementById('editPostModal').classList.add('active');
    console.log('Editing post:', postId);
}

function openApprovePostModal(postId) {
    document.getElementById('approvePostModal').classList.add('active');
    document.getElementById('approvePostId').textContent = postId;
}

function openRejectPostModal(postId) {
    document.getElementById('rejectPostModal').classList.add('active');
    document.getElementById('rejectPostId').textContent = postId;
}

function openDeleteModal(postId) {
    document.getElementById('deletePostModal').classList.add('active');
    document.getElementById('deletePostId').textContent = postId;
}

function openReviewFlagModal(postId) {
    document.getElementById('reviewFlagModal').classList.add('active');
    document.getElementById('flaggedPostId').textContent = postId;
}

// Exchange Functions
function viewExchange(exchangeId) {
    document.getElementById('viewExchangeModal').classList.add('active');
    console.log('Viewing exchange:', exchangeId);
}

function openMonitorModal(exchangeId) {
    document.getElementById('monitorExchangeModal').classList.add('active');
    document.getElementById('monitorExchangeId').textContent = exchangeId;
}

function viewExchangeStats(exchangeId) {
    document.getElementById('statsModal').classList.add('active');
    console.log('Viewing stats for:', exchangeId);
}

function closeResourceModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
    }
}
</script>