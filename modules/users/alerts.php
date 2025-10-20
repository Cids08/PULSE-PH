<!-- CSS is loaded from separate file: css/alert.css -->

<main class="alert-page">
    <div class="container py-3">
        <!-- Emergency Alert Banner -->
        <div class="emergency-banner">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <div>
                <h4>Emergency Alert System</h4>
                <p>For immediate emergencies, call 911 or your barangay hotline</p>
            </div>
        </div>

        <!-- Emergency Contact Cards -->
        <div class="emergency-contacts mb-3">
            <h6 class="section-title">Quick Contact</h6>
            <div class="contact-grid">
                <a href="tel:911" class="contact-card">
                    <div class="contact-icon bg-danger">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="contact-info">
                        <span class="contact-label">Emergency</span>
                        <span class="contact-number">911</span>
                    </div>
                </a>

                <a href="tel:+639123456789" class="contact-card">
                    <div class="contact-icon bg-primary">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="contact-info">
                        <span class="contact-label">Barangay</span>
                        <span class="contact-number">0912-345-6789</span>
                    </div>
                </a>

                <a href="tel:117" class="contact-card">
                    <div class="contact-icon bg-warning">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="contact-info">
                        <span class="contact-label">Police</span>
                        <span class="contact-number">117</span>
                    </div>
                </a>

                <a href="tel:160" class="contact-card">
                    <div class="contact-icon bg-info">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="contact-info">
                        <span class="contact-label">Fire</span>
                        <span class="contact-number">160</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Emergency Alert Form -->
        <div class="alert-form-card">
            <h6 class="section-title">Report Emergency or Complaint</h6>
            
            <form id="emergencyAlertForm">
                <!-- Report Type Tabs -->
                <div class="report-type-tabs mb-3">
                    <button type="button" class="report-tab active" data-report-type="emergency">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        Emergency
                    </button>
                    <button type="button" class="report-tab" data-report-type="complaint">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        Complaint
                    </button>
                </div>

                <!-- Emergency Type (for emergencies) -->
                <div id="emergencyTypes" class="mb-3">
                    <label class="form-label">Emergency Type *</label>
                    <div class="emergency-type-grid">
                        <button type="button" class="emergency-type-btn" data-type="medical">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                            </svg>
                            <span>Medical</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="fire">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                            </svg>
                            <span>Fire</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="crime">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Crime</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="accident">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>Accident</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="flood">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                            </svg>
                            <span>Flood</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="other">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="1"></circle>
                                <circle cx="19" cy="12" r="1"></circle>
                                <circle cx="5" cy="12" r="1"></circle>
                            </svg>
                            <span>Other</span>
                        </button>
                    </div>
                    <input type="hidden" id="emergencyType" required>
                </div>

                <!-- Complaint Type (for complaints) -->
                <div id="complaintTypes" class="mb-3" style="display: none;">
                    <label class="form-label">Complaint Type *</label>
                    <div class="emergency-type-grid">
                        <button type="button" class="emergency-type-btn" data-type="streetlight">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="9" y1="18" x2="15" y2="18"></line>
                                <line x1="12" y1="2" x2="12" y2="18"></line>
                                <path d="M18 8c0-3.3-2.7-6-6-6S6 4.7 6 8c0 1.7.7 3.2 1.8 4.3L12 18l4.2-5.7C17.3 11.2 18 9.7 18 8z"></path>
                            </svg>
                            <span>Street Light</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="drainage">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                            </svg>
                            <span>Drainage</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="road">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3h18v18H3z"></path>
                                <path d="M9 8h6"></path>
                                <path d="M9 12h6"></path>
                                <path d="M9 16h6"></path>
                            </svg>
                            <span>Road Damage</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="garbage">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            <span>Garbage</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="noise">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                                <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                            </svg>
                            <span>Noise</span>
                        </button>
                        <button type="button" class="emergency-type-btn" data-type="other-complaint">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="1"></circle>
                                <circle cx="19" cy="12" r="1"></circle>
                                <circle cx="5" cy="12" r="1"></circle>
                            </svg>
                            <span>Other</span>
                        </button>
                    </div>
                    <input type="hidden" id="complaintType">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" id="alertDescription" rows="4" placeholder="Describe the emergency situation..." required></textarea>
                </div>

                <!-- Location -->
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <div class="location-input">
                        <input type="text" class="form-control" id="locationAddress" placeholder="Detecting your location..." readonly>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="getLocationBtn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            Get Location
                        </button>
                    </div>
                    <small class="text-muted">GPS coordinates will be automatically captured</small>
                    <div id="locationCoords" class="mt-2" style="display: none;">
                        <small class="text-success">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Location captured: <span id="coordsDisplay"></span>
                        </small>
                    </div>
                </div>

                <!-- Media Upload -->
                <div class="mb-3">
                    <label class="form-label">Attach Photos/Videos (Optional)</label>
                    <div class="media-upload-area" id="mediaUploadArea">
                        <input type="file" id="mediaInput" accept="image/*,video/*" multiple style="display: none;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <p>Tap to upload photos or videos</p>
                        <small>Maximum 5 files, 10MB each</small>
                    </div>
                    <div id="mediaPreview" class="media-preview"></div>
                </div>

                <!-- Auto-call Option -->
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoCallSwitch">
                        <label class="form-check-label" for="autoCallSwitch">
                            <strong>Auto-call Barangay after submitting</strong>
                            <br><small class="text-muted">Automatically dial barangay hotline after alert is sent</small>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="submit-button-wrapper">
                    <button type="submit" class="btn btn-danger btn-lg w-100 submit-alert-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        </svg>
                        <span id="submitButtonText">Send Emergency Alert</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Alert History -->
        <div class="alert-history mt-4">
            <h6 class="section-title">Alert History</h6>
            <div class="history-list">
                <div class="history-item">
                    <div class="history-icon bg-danger">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                        </svg>
                    </div>
                    <div class="history-content">
                        <div class="history-header">
                            <h6>Medical Emergency</h6>
                            <span class="badge bg-success">Resolved</span>
                        </div>
                        <p class="history-desc">Elderly person fell and injured</p>
                        <div class="history-meta">
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Oct 7, 2024 - 3:45 PM
                            </span>
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 3, Block 2
                            </span>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewAlertDetails(1)">View</button>
                </div>

                <div class="history-item">
                    <div class="history-icon bg-warning">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                        </svg>
                    </div>
                    <div class="history-content">
                        <div class="history-header">
                            <h6>Fire Reported</h6>
                            <span class="badge bg-success">Resolved</span>
                        </div>
                        <p class="history-desc">Small fire in residential area</p>
                        <div class="history-meta">
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Oct 5, 2024 - 10:20 AM
                            </span>
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 1, Block 5
                            </span>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewAlertDetails(2)">View</button>
                </div>

                <div class="history-item">
                    <div class="history-icon bg-info">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                        </svg>
                    </div>
                    <div class="history-content">
                        <div class="history-header">
                            <h6>Flood Warning</h6>
                            <span class="badge bg-secondary">Closed</span>
                        </div>
                        <p class="history-desc">Heavy rain causing street flooding</p>
                        <div class="history-meta">
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Oct 1, 2024 - 6:15 PM
                            </span>
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Zone 2, Block 8
                            </span>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewAlertDetails(3)">View</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// ==================== EMERGENCY ALERT FUNCTIONALITY ====================

let currentLocation = { lat: null, lng: null };
let selectedEmergencyType = '';
let uploadedFiles = [];
let currentReportType = 'emergency';

// Report Type Tabs
document.querySelectorAll('.report-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        // Remove active from all
        document.querySelectorAll('.report-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        currentReportType = this.getAttribute('data-report-type');
        
        // Toggle visibility
        if (currentReportType === 'emergency') {
            document.getElementById('emergencyTypes').style.display = 'block';
            document.getElementById('complaintTypes').style.display = 'none';
            document.getElementById('submitButtonText').textContent = 'Send Emergency Alert';
            document.querySelector('.submit-alert-btn').classList.remove('btn-warning');
            document.querySelector('.submit-alert-btn').classList.add('btn-danger');
        } else {
            document.getElementById('emergencyTypes').style.display = 'none';
            document.getElementById('complaintTypes').style.display = 'block';
            document.getElementById('submitButtonText').textContent = 'Submit Complaint';
            document.querySelector('.submit-alert-btn').classList.remove('btn-danger');
            document.querySelector('.submit-alert-btn').classList.add('btn-warning');
        }
        
        // Reset selections
        document.querySelectorAll('.emergency-type-btn').forEach(b => b.classList.remove('active'));
        selectedEmergencyType = '';
        
        // Haptic feedback
        if (navigator.vibrate) navigator.vibrate(10);
    });
});

// Emergency Type Selection
document.querySelectorAll('.emergency-type-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all
        document.querySelectorAll('.emergency-type-btn').forEach(b => b.classList.remove('active'));
        
        // Add active to clicked
        this.classList.add('active');
        selectedEmergencyType = this.getAttribute('data-type');
        document.getElementById('emergencyType').value = selectedEmergencyType;
        
        // Haptic feedback
        if (navigator.vibrate) navigator.vibrate(10);
    });
});

// Get Location
document.getElementById('getLocationBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Getting...';
    
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                currentLocation.lat = position.coords.latitude;
                currentLocation.lng = position.coords.longitude;
                
                // Update UI
                document.getElementById('locationAddress').value = `Lat: ${currentLocation.lat.toFixed(6)}, Lng: ${currentLocation.lng.toFixed(6)}`;
                document.getElementById('coordsDisplay').textContent = `${currentLocation.lat.toFixed(6)}, ${currentLocation.lng.toFixed(6)}`;
                document.getElementById('locationCoords').style.display = 'block';
                
                btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Located';
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-success');
                
                // Haptic feedback
                if (navigator.vibrate) navigator.vibrate([10, 50, 10]);
            },
            function(error) {
                alert('Unable to get location: ' + error.message);
                btn.disabled = false;
                btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> Get Location';
            }
        );
    } else {
        alert('Geolocation is not supported by your browser');
        btn.disabled = false;
        btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> Get Location';
    }
});

// Auto-get location on page load
window.addEventListener('load', function() {
    setTimeout(() => {
        document.getElementById('getLocationBtn')?.click();
    }, 500);
});

// Media Upload
document.getElementById('mediaUploadArea')?.addEventListener('click', function() {
    document.getElementById('mediaInput').click();
});

document.getElementById('mediaInput')?.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    if (uploadedFiles.length + files.length > 5) {
        alert('Maximum 5 files allowed');
        return;
    }
    
    files.forEach(file => {
        if (file.size > 10 * 1024 * 1024) {
            alert(`${file.name} is too large. Maximum 10MB per file.`);
            return;
        }
        
        uploadedFiles.push(file);
        
        // Create preview
        const preview = document.createElement('div');
        preview.className = 'media-preview-item';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-media" onclick="removeMedia(${uploadedFiles.length - 1})">×</button>
                `;
            };
            reader.readAsDataURL(file);
        } else if (file.type.startsWith('video/')) {
            preview.innerHTML = `
                <div class="video-placeholder">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                    </svg>
                    <span>${file.name}</span>
                </div>
                <button type="button" class="remove-media" onclick="removeMedia(${uploadedFiles.length - 1})">×</button>
            `;
        }
        
        document.getElementById('mediaPreview').appendChild(preview);
    });
});

// Remove Media
function removeMedia(index) {
    uploadedFiles.splice(index, 1);
    document.querySelectorAll('.media-preview-item')[index].remove();
}

// Submit Alert Form
document.getElementById('emergencyAlertForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!selectedEmergencyType) {
        alert('Please select an emergency type');
        return;
    }
    
    const description = document.getElementById('alertDescription').value;
    const autoCall = document.getElementById('autoCallSwitch').checked;
    
    // Show confirmation
    if (confirm('Send emergency alert to Barangay Officials?')) {
        // Show loading
        const submitBtn = document.querySelector('.submit-alert-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending Alert...';
        
        // Simulate sending (replace with actual API call)
        setTimeout(() => {
            alert('Emergency alert sent successfully!\n\nBarangay officials have been notified and will respond shortly.');
            
            // Reset form
            document.getElementById('emergencyAlertForm').reset();
            selectedEmergencyType = '';
            uploadedFiles = [];
            document.getElementById('mediaPreview').innerHTML = '';
            document.querySelectorAll('.emergency-type-btn').forEach(b => b.classList.remove('active'));
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path></svg>Send Emergency Alert';
            
            // Auto-call if enabled
            if (autoCall) {
                setTimeout(() => {
                    if (confirm('Auto-calling Barangay hotline now. Proceed?')) {
                        window.location.href = 'tel:+639123456789';
                    }
                }, 1000);
            }
            
            // Haptic feedback
            if (navigator.vibrate) navigator.vibrate([50, 100, 50]);
        }, 2000);
    }
});

// View Alert Details
function viewAlertDetails(id) {
    alert(`Viewing details for alert #${id}\n\nThis would open a detailed view with:\n- Full description\n- Attached media\n- Response timeline\n- Current status`);
}

// Haptic feedback for contact cards
document.querySelectorAll('.contact-card').forEach(card => {
    card.addEventListener('click', function() {
        if (navigator.vibrate) navigator.vibrate(20);
    });
});
</script>