<main class="profile-page">
    <div class="container py-4">
        <!-- Profile Header Card -->
        <div class="card profile-header-card mb-3">
            <div class="card-body text-center">
                <div class="position-relative d-inline-block mb-3">
                    <div class="profile-avatar-large">
                        <img src="https://via.placeholder.com/120" alt="Profile" id="profileImage">
                    </div>
                    <button class="btn btn-primary btn-sm btn-change-photo" id="changePhotoBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                            <circle cx="12" cy="13" r="4"></circle>
                        </svg>
                    </button>
                    <input type="file" id="photoInput" accept="image/*" style="display: none;">
                </div>
                <h4 class="mb-1" id="displayName">Juan Dela Cruz</h4>
                <p class="text-muted mb-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Barangay 123, Pasay City
                </p>
                <div class="verification-badge">
                    <span class="badge bg-success">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        Verified Resident
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-2 mb-3">
            <div class="col-4">
                <div class="card text-center">
                    <div class="card-body py-3">
                        <h5 class="mb-0 text-primary">3</h5>
                        <small class="text-muted">Resources Shared</small>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card text-center">
                    <div class="card-body py-3">
                        <h5 class="mb-0 text-success">12</h5>
                        <small class="text-muted">Alerts Sent</small>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card text-center">
                    <div class="card-body py-3">
                        <h5 class="mb-0 text-info">5</h5>
                        <small class="text-muted">Active Days</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs profile-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#personal-info" type="button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Personal
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#verification" type="button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    Verification
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#emergency" type="button">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    </svg>
                    Emergency
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Personal Information Tab -->
            <div class="tab-pane fade show active" id="personal-info" role="tabpanel">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Personal Information</h6>
                        <button class="btn btn-sm btn-outline-primary" id="editPersonalBtn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Edit
                        </button>
                    </div>
                    <div class="card-body">
                        <form id="personalInfoForm">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullName" value="Juan Dela Cruz" disabled>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" value="1990-01-15" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" id="gender" disabled>
                                        <option value="male" selected>Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" value="juan.delacruz@email.com" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" id="mobile" value="+63 912 345 6789" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Complete Address</label>
                                <textarea class="form-control" id="address" rows="3" disabled>Block 5, Lot 10, Zone 3
Barangay 123, Pasay City
Metro Manila, 1300</textarea>
                            </div>

                            <div class="d-none" id="saveButtonGroup">
                                <button type="button" class="btn btn-primary me-2" id="savePersonalBtn">Save Changes</button>
                                <button type="button" class="btn btn-secondary" id="cancelPersonalBtn">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Verification Tab -->
            <div class="tab-pane fade" id="verification" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Barangay ID Verification</h6>
                    </div>
                    <div class="card-body">
                        <div class="verification-status mb-4">
                            <div class="alert alert-success d-flex align-items-center">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-3">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <div>
                                    <strong>Verified</strong>
                                    <p class="mb-0 small">Your account has been verified on October 5, 2024</p>
                                </div>
                            </div>
                        </div>

                        <div class="verification-details">
                            <div class="info-row">
                                <span class="label">Barangay ID Number</span>
                                <span class="value">BRG-2024-001234</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Verification Date</span>
                                <span class="value">October 5, 2024</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Valid Until</span>
                                <span class="value">October 5, 2025</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Verified By</span>
                                <span class="value">Barangay Admin</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="mb-3">Uploaded Documents</h6>
                            <div class="document-list">
                                <div class="document-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <div class="document-info">
                                        <div class="document-name">Valid ID - Front</div>
                                        <small class="text-muted">Uploaded: Oct 1, 2024</small>
                                    </div>
                                    <span class="badge bg-success">Approved</span>
                                </div>
                                <div class="document-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <div class="document-info">
                                        <div class="document-name">Proof of Residency</div>
                                        <small class="text-muted">Uploaded: Oct 1, 2024</small>
                                    </div>
                                    <span class="badge bg-success">Approved</span>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-outline-primary mt-3">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            Upload Additional Documents
                        </button>
                    </div>
                </div>
            </div>

            <!-- Emergency Information Tab -->
            <div class="tab-pane fade" id="emergency" role="tabpanel">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Emergency Contact Information</h6>
                        <button class="btn btn-sm btn-outline-primary" id="editEmergencyBtn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Edit
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-4">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            This information will be used in case of emergencies
                        </div>

                        <form id="emergencyForm">
                            <h6 class="mb-3">Primary Emergency Contact</h6>
                            <div class="mb-3">
                                <label class="form-label">Contact Name</label>
                                <input type="text" class="form-control" id="emergencyName1" value="Maria Dela Cruz" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Relationship</label>
                                <select class="form-select" id="emergencyRelation1" disabled>
                                    <option value="spouse" selected>Spouse</option>
                                    <option value="parent">Parent</option>
                                    <option value="sibling">Sibling</option>
                                    <option value="child">Child</option>
                                    <option value="friend">Friend</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Contact Number</label>
                                <input type="tel" class="form-control" id="emergencyPhone1" value="+63 917 123 4567" disabled>
                            </div>

                            <h6 class="mb-3">Secondary Emergency Contact</h6>
                            <div class="mb-3">
                                <label class="form-label">Contact Name</label>
                                <input type="text" class="form-control" id="emergencyName2" value="Pedro Dela Cruz" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Relationship</label>
                                <select class="form-select" id="emergencyRelation2" disabled>
                                    <option value="parent" selected>Parent</option>
                                    <option value="spouse">Spouse</option>
                                    <option value="sibling">Sibling</option>
                                    <option value="child">Child</option>
                                    <option value="friend">Friend</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="tel" class="form-control" id="emergencyPhone2" value="+63 918 765 4321" disabled>
                            </div>

                            <h6 class="mb-3 mt-4">Medical Information</h6>
                            <div class="mb-3">
                                <label class="form-label">Blood Type</label>
                                <select class="form-select" id="bloodType" disabled>
                                    <option value="">Select blood type</option>
                                    <option value="A+" selected>A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Allergies</label>
                                <textarea class="form-control" id="allergies" rows="2" placeholder="List any known allergies" disabled>Penicillin, Peanuts</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Medical Conditions</label>
                                <textarea class="form-control" id="medicalConditions" rows="2" placeholder="List any medical conditions" disabled>Hypertension</textarea>
                            </div>

                            <div class="d-none" id="saveEmergencyGroup">
                                <button type="button" class="btn btn-primary me-2" id="saveEmergencyBtn">Save Changes</button>
                                <button type="button" class="btn btn-secondary" id="cancelEmergencyBtn">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- CSS is loaded from separate file: css/profile.css -->

<script>
// Profile Edit Functionality
document.getElementById('editPersonalBtn')?.addEventListener('click', function() {
    const form = document.getElementById('personalInfoForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => input.disabled = false);
    document.getElementById('saveButtonGroup').classList.remove('d-none');
    this.classList.add('d-none');
});

document.getElementById('cancelPersonalBtn')?.addEventListener('click', function() {
    const form = document.getElementById('personalInfoForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => input.disabled = true);
    document.getElementById('saveButtonGroup').classList.add('d-none');
    document.getElementById('editPersonalBtn').classList.remove('d-none');
});

document.getElementById('savePersonalBtn')?.addEventListener('click', function() {
    alert('Personal information updated successfully!');
    document.getElementById('cancelPersonalBtn').click();
});

// Emergency Contact Edit
document.getElementById('editEmergencyBtn')?.addEventListener('click', function() {
    const form = document.getElementById('emergencyForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => input.disabled = false);
    document.getElementById('saveEmergencyGroup').classList.remove('d-none');
    this.classList.add('d-none');
});

document.getElementById('cancelEmergencyBtn')?.addEventListener('click', function() {
    const form = document.getElementById('emergencyForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => input.disabled = true);
    document.getElementById('saveEmergencyGroup').classList.add('d-none');
    document.getElementById('editEmergencyBtn').classList.remove('d-none');
});

document.getElementById('saveEmergencyBtn')?.addEventListener('click', function() {
    alert('Emergency information updated successfully!');
    document.getElementById('cancelEmergencyBtn').click();
});

// Photo Upload
document.getElementById('changePhotoBtn')?.addEventListener('click', function() {
    document.getElementById('photoInput').click();
});

document.getElementById('photoInput')?.addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('profileImage').src = event.target.result;
            alert('Profile photo updated!');
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>