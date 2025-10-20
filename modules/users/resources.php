<!-- CSS is loaded from separate file: css/resources.css -->

<main class="resources-page">
    <div class="container py-3">
        <!-- Quick Action Buttons -->
        <div class="quick-actions mb-3">
            <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#postResourceModal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Post a Resource
            </button>
            <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#requestResourceModal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4"></path>
                    <path d="M12 8h.01"></path>
                </svg>
                Request a Resource
            </button>
        </div>

        <!-- Search and Filter -->
        <div class="search-filter-section mb-3">
            <div class="search-box mb-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <input type="text" class="form-control" id="searchResources" placeholder="Search resources...">
            </div>
            
            <div class="filter-chips">
                <button class="chip active" data-filter="all">All</button>
                <button class="chip" data-filter="tools">Tools</button>
                <button class="chip" data-filter="goods">Goods</button>
                <button class="chip" data-filter="services">Services</button>
                <button class="chip" data-filter="food">Food</button>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs resource-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#available" type="button">
                    Available
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#myResources" type="button">
                    My Resources
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#exchanges" type="button">
                    Exchanges
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Available Resources Tab -->
            <div class="tab-pane fade show active" id="available" role="tabpanel">
                <div class="resources-grid">
                    <!-- Resource Card 1 -->
                    <div class="resource-card" data-category="tools">
                        <div class="resource-image">
                            <img src="https://via.placeholder.com/300x200?text=Electric+Drill" alt="Electric Drill">
                            <span class="resource-badge badge-tools">Tools</span>
                        </div>
                        <div class="resource-content">
                            <h5 class="resource-title">Electric Drill</h5>
                            <p class="resource-owner">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Pedro Santos
                            </p>
                            <p class="resource-location">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 3, Block 2
                            </p>
                            <div class="resource-meta">
                                <span class="status-available">Available</span>
                                <span class="rating">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="gold" stroke="gold" stroke-width="2">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                    4.8
                                </span>
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="requestResource(1)">Request</button>
                        </div>
                    </div>

                    <!-- Resource Card 2 -->
                    <div class="resource-card" data-category="services">
                        <div class="resource-image">
                            <img src="https://via.placeholder.com/300x200?text=Plumbing+Service" alt="Plumbing">
                            <span class="resource-badge badge-services">Services</span>
                        </div>
                        <div class="resource-content">
                            <h5 class="resource-title">Plumbing Service</h5>
                            <p class="resource-owner">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Mario Reyes
                            </p>
                            <p class="resource-location">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 1, Block 5
                            </p>
                            <div class="resource-meta">
                                <span class="status-available">Available</span>
                                <span class="rating">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="gold" stroke="gold" stroke-width="2">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                    5.0
                                </span>
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="requestResource(2)">Request</button>
                        </div>
                    </div>

                    <!-- Resource Card 3 -->
                    <div class="resource-card" data-category="goods">
                        <div class="resource-image">
                            <img src="https://via.placeholder.com/300x200?text=Rice+5kg" alt="Rice">
                            <span class="resource-badge badge-goods">Goods</span>
                        </div>
                        <div class="resource-content">
                            <h5 class="resource-title">Rice (5kg)</h5>
                            <p class="resource-owner">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Ana Cruz
                            </p>
                            <p class="resource-location">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 2, Block 8
                            </p>
                            <div class="resource-meta">
                                <span class="status-available">Available</span>
                                <span class="rating">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="gold" stroke="gold" stroke-width="2">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                    4.9
                                </span>
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="requestResource(3)">Request</button>
                        </div>
                    </div>

                    <!-- Resource Card 4 -->
                    <div class="resource-card" data-category="tools">
                        <div class="resource-image">
                            <img src="https://via.placeholder.com/300x200?text=Ladder" alt="Ladder">
                            <span class="resource-badge badge-tools">Tools</span>
                        </div>
                        <div class="resource-content">
                            <h5 class="resource-title">Extension Ladder</h5>
                            <p class="resource-owner">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Luis Garcia
                            </p>
                            <p class="resource-location">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 4, Block 1
                            </p>
                            <div class="resource-meta">
                                <span class="status-available">Available</span>
                                <span class="rating">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="gold" stroke="gold" stroke-width="2">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                    4.7
                                </span>
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mt-2" onclick="requestResource(4)">Request</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Resources Tab -->
            <div class="tab-pane fade" id="myResources" role="tabpanel">
                <div class="my-resources-list">
                    <div class="my-resource-item">
                        <div class="resource-info">
                            <h6>Garden Tools Set</h6>
                            <small class="text-muted">Posted 2 days ago</small>
                        </div>
                        <div class="resource-actions">
                            <span class="badge bg-success">Active</span>
                            <button class="btn btn-sm btn-outline-primary" onclick="editResource(1)">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteResource(1)">Delete</button>
                        </div>
                    </div>

                    <div class="my-resource-item">
                        <div class="resource-info">
                            <h6>Camping Tent</h6>
                            <small class="text-muted">Posted 5 days ago</small>
                        </div>
                        <div class="resource-actions">
                            <span class="badge bg-warning">Borrowed</span>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewDetails(2)">Details</button>
                        </div>
                    </div>

                    <div class="empty-state" style="display: none;">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        </svg>
                        <p>You haven't posted any resources yet</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postResourceModal">Post Your First Resource</button>
                    </div>
                </div>
            </div>

            <!-- Exchanges Tab -->
            <div class="tab-pane fade" id="exchanges" role="tabpanel">
                <!-- Ongoing Exchanges -->
                <h6 class="section-title">Ongoing</h6>
                <div class="exchange-list mb-4">
                    <div class="exchange-item">
                        <div class="exchange-icon bg-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            </svg>
                        </div>
                        <div class="exchange-content">
                            <h6>Borrowed: Electric Drill</h6>
                            <p class="mb-1"><small>From: Pedro Santos</small></p>
                            <small class="text-muted">Due: Oct 15, 2024</small>
                        </div>
                        <button class="btn btn-sm btn-success" onclick="completeExchange(1)">Return</button>
                    </div>

                    <div class="exchange-item">
                        <div class="exchange-icon bg-warning">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div class="exchange-content">
                            <h6>Lent: Camping Tent</h6>
                            <p class="mb-1"><small>To: Maria Lopez</small></p>
                            <small class="text-muted">Expected return: Oct 20, 2024</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="sendReminder(2)">Remind</button>
                    </div>
                </div>

                <!-- Completed Exchanges -->
                <h6 class="section-title">Completed</h6>
                <div class="exchange-list">
                    <div class="exchange-item completed">
                        <div class="exchange-icon bg-success">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div class="exchange-content">
                            <h6>Borrowed: Garden Hose</h6>
                            <p class="mb-1"><small>From: Juan Reyes</small></p>
                            <small class="text-muted">Completed: Oct 5, 2024</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ratingModal" onclick="setRatingTarget(1)">Rate</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Post Resource Modal -->
<div class="modal fade" id="postResourceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Post a Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="postResourceForm">
                    <div class="mb-3">
                        <label class="form-label">Resource Type</label>
                        <select class="form-select" required>
                            <option value="">Select type</option>
                            <option value="tools">Tools</option>
                            <option value="goods">Goods</option>
                            <option value="services">Services</option>
                            <option value="food">Food</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Resource Name</label>
                        <input type="text" class="form-control" placeholder="e.g., Electric Drill" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3" placeholder="Describe your resource..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Photo (Optional)</label>
                        <input type="file" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Availability</label>
                        <select class="form-select" required>
                            <option value="immediately">Available Immediately</option>
                            <option value="schedule">Schedule Availability</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitResource()">Post Resource</button>
            </div>
        </div>
    </div>
</div>

<!-- Request Resource Modal -->
<div class="modal fade" id="requestResourceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request a Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="requestResourceForm">
                    <div class="mb-3">
                        <label class="form-label">What do you need?</label>
                        <input type="text" class="form-control" placeholder="e.g., Lawn Mower" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" required>
                            <option value="">Select category</option>
                            <option value="tools">Tools</option>
                            <option value="goods">Goods</option>
                            <option value="services">Services</option>
                            <option value="food">Food</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Details</label>
                        <textarea class="form-control" rows="3" placeholder="Describe what you're looking for..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">When do you need it?</label>
                        <input type="date" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitRequest()">Submit Request</button>
            </div>
        </div>
    </div>
</div>

<!-- Rating Modal -->
<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rate this Exchange</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="star-rating mb-3">
                    <span class="star" data-rating="1">★</span>
                    <span class="star" data-rating="2">★</span>
                    <span class="star" data-rating="3">★</span>
                    <span class="star" data-rating="4">★</span>
                    <span class="star" data-rating="5">★</span>
                </div>
                <textarea class="form-control" rows="3" placeholder="Add a comment (optional)"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitRating()">Submit</button>
            </div>
        </div>
    </div>
</div>

<script>
// ==================== RESOURCE SHARING FUNCTIONALITY ====================

// Filter Resources
document.querySelectorAll('.chip').forEach(chip => {
    chip.addEventListener('click', function() {
        // Remove active class from all chips
        document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
        // Add active class to clicked chip
        this.classList.add('active');
        
        const filter = this.getAttribute('data-filter');
        const cards = document.querySelectorAll('.resource-card');
        
        cards.forEach(card => {
            if (filter === 'all') {
                card.style.display = 'block';
            } else {
                const category = card.getAttribute('data-category');
                card.style.display = category === filter ? 'block' : 'none';
            }
        });
    });
});

// Search Resources
document.getElementById('searchResources')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.resource-card');
    
    cards.forEach(card => {
        const title = card.querySelector('.resource-title').textContent.toLowerCase();
        const owner = card.querySelector('.resource-owner').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || owner.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Request Resource
function requestResource(id) {
    if (confirm('Do you want to request this resource?')) {
        alert('Request sent successfully! The owner will be notified.');
        // In production, send request to backend
        console.log('Requesting resource ID:', id);
    }
}

// Submit Post Resource Form
function submitResource() {
    const form = document.getElementById('postResourceForm');
    
    if (form.checkValidity()) {
        alert('Resource posted successfully!');
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('postResourceModal'));
        modal.hide();
        
        // Reset form
        form.reset();
        
        // In production, send data to backend
        console.log('Resource posted');
    } else {
        form.classList.add('was-validated');
    }
}

// Submit Request Resource Form
function submitRequest() {
    const form = document.getElementById('requestResourceForm');
    
    if (form.checkValidity()) {
        alert('Request submitted successfully! You will be notified when someone responds.');
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('requestResourceModal'));
        modal.hide();
        
        // Reset form
        form.reset();
        
        // In production, send data to backend
        console.log('Resource request submitted');
    } else {
        form.classList.add('was-validated');
    }
}

// Edit Resource
function editResource(id) {
    alert('Edit functionality - Resource ID: ' + id);
    // In production, open edit modal with pre-filled data
    console.log('Editing resource:', id);
}

// Delete Resource
function deleteResource(id) {
    if (confirm('Are you sure you want to delete this resource?')) {
        alert('Resource deleted successfully!');
        // In production, send delete request to backend
        console.log('Deleting resource:', id);
        
        // Remove from UI
        event.target.closest('.my-resource-item').remove();
    }
}

// View Details
function viewDetails(id) {
    alert('Viewing details for resource ID: ' + id);
    // In production, show detailed view modal
    console.log('View details:', id);
}

// Complete Exchange
function completeExchange(id) {
    if (confirm('Mark this exchange as completed?')) {
        alert('Exchange completed! Please rate your experience.');
        
        // Show rating modal
        const ratingModal = new bootstrap.Modal(document.getElementById('ratingModal'));
        setRatingTarget(id);
        ratingModal.show();
        
        // In production, update backend
        console.log('Completing exchange:', id);
    }
}

// Send Reminder
function sendReminder(id) {
    alert('Reminder sent successfully!');
    // In production, send notification to borrower
    console.log('Sending reminder for exchange:', id);
}

// Star Rating System
let selectedRating = 0;
let currentRatingTarget = null;

document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        selectedRating = parseInt(this.getAttribute('data-rating'));
        
        // Update visual state
        document.querySelectorAll('.star').forEach((s, index) => {
            if (index < selectedRating) {
                s.style.color = '#fbbf24';
            } else {
                s.style.color = '#d1d5db';
            }
        });
    });
    
    // Hover effect
    star.addEventListener('mouseenter', function() {
        const rating = parseInt(this.getAttribute('data-rating'));
        document.querySelectorAll('.star').forEach((s, index) => {
            if (index < rating) {
                s.style.color = '#fbbf24';
            } else {
                s.style.color = '#d1d5db';
            }
        });
    });
});

// Reset stars on mouse leave
document.querySelector('.star-rating')?.addEventListener('mouseleave', function() {
    document.querySelectorAll('.star').forEach((s, index) => {
        if (index < selectedRating) {
            s.style.color = '#fbbf24';
        } else {
            s.style.color = '#d1d5db';
        }
    });
});

// Set Rating Target
function setRatingTarget(id) {
    currentRatingTarget = id;
    selectedRating = 0;
    
    // Reset stars
    document.querySelectorAll('.star').forEach(s => {
        s.style.color = '#d1d5db';
    });
}

// Submit Rating
function submitRating() {
    if (selectedRating === 0) {
        alert('Please select a rating');
        return;
    }
    
    const comment = document.querySelector('#ratingModal textarea').value;
    
    alert(`Rating submitted: ${selectedRating} stars\nComment: ${comment || 'No comment'}`);
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('ratingModal'));
    modal.hide();
    
    // Reset form
    document.querySelector('#ratingModal textarea').value = '';
    selectedRating = 0;
    
    // In production, send to backend
    console.log('Rating submitted:', {
        target: currentRatingTarget,
        rating: selectedRating,
        comment: comment
    });
}

// Initialize star rating display
document.querySelectorAll('.star').forEach(s => {
    s.style.color = '#d1d5db';
    s.style.cursor = 'pointer';
    s.style.fontSize = '32px';
    s.style.transition = 'color 0.2s ease';
});

// Haptic Feedback for Mobile
function vibrateDevice() {
    if (navigator.vibrate) {
        navigator.vibrate(10);
    }
}

// Add haptic feedback to buttons
document.querySelectorAll('.btn, .chip').forEach(element => {
    element.addEventListener('click', vibrateDevice);
});
</script>

<style>
/* Star Rating Styles */
.star-rating {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.star {
    font-size: 32px;
    cursor: pointer;
    transition: color 0.2s ease, transform 0.2s ease;
    color: #d1d5db;
}

.star:hover {
    transform: scale(1.2);
}

.star:active {
    transform: scale(0.95);
}
</style>