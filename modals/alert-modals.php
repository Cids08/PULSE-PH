<!-- View Alert Modal -->
<div id="viewAlertModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Emergency Alert Details</h3>
            <button class="modal-close" onclick="closeAlertModal('viewAlertModal')">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Priority Indicator -->
            <div class="priority-indicator critical">
                <div class="priority-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="priority-text">
                    <div class="priority-label">Priority Level</div>
                    <div class="priority-level">Critical - Medical Emergency</div>
                </div>
            </div>
            
            <!-- Sender Profile -->
            <div class="modal-content-section">
                <span class="modal-label">Sender Profile</span>
                <div class="sender-profile-card">
                    <div class="sender-profile-header">
                        <div class="sender-avatar-large">JD</div>
                        <div class="sender-profile-info">
                            <div class="sender-name">Juan Dela Cruz</div>
                            <div class="sender-contact">
                                <i class="fas fa-phone"></i> +63 912 345 6789
                            </div>
                            <div class="sender-contact">
                                <i class="fas fa-envelope"></i> juan.delacruz@email.com
                            </div>
                        </div>
                    </div>
                    <div class="sender-details-grid">
                        <div class="sender-detail-item">
                            <div class="sender-detail-label">Resident ID</div>
                            <div class="sender-detail-value">RES-001234</div>
                        </div>
                        <div class="sender-detail-item">
                            <div class="sender-detail-label">Address</div>
                            <div class="sender-detail-value">123 Main St, Barangay 76-A</div>
                        </div>
                        <div class="sender-detail-item">
                            <div class="sender-detail-label">Emergency Contact</div>
                            <div class="sender-detail-value">+63 917 654 3210</div>
                        </div>
                        <div class="sender-detail-item">
                            <div class="sender-detail-label">Blood Type</div>
                            <div class="sender-detail-value">O+</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alert Information -->
            <div class="modal-content-section">
                <span class="modal-label">Alert Information</span>
                <div class="alert-details-grid">
                    <div class="alert-detail-item">
                        <div class="alert-detail-label">Alert ID</div>
                        <div class="alert-detail-value">ALR-00234</div>
                    </div>
                    <div class="alert-detail-item">
                        <div class="alert-detail-label">Type</div>
                        <div class="alert-detail-value">Medical Emergency</div>
                    </div>
                    <div class="alert-detail-item">
                        <div class="alert-detail-label">Time Reported</div>
                        <div class="alert-detail-value">2 mins ago</div>
                    </div>
                    <div class="alert-detail-item">
                        <div class="alert-detail-label">Status</div>
                        <div class="alert-detail-value"><span class="badge badge-alert">Active</span></div>
                    </div>
                </div>
            </div>
            
            <!-- Message -->
            <div class="modal-content-section">
                <span class="modal-label">Emergency Message</span>
                <div class="alert-message-box">
                    <p>Emergency! My father is having chest pains and difficulty breathing. Need immediate medical assistance!</p>
                </div>
            </div>
            
            <!-- Location -->
            <div class="modal-content-section">
                <span class="modal-label">Location & Contact</span>
                <div class="location-map">
                    <div class="location-map-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="location-coordinates">14.5378° N, 121.0142° E</div>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">123 Main Street, Barangay 76-A, Pasay City</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nearest Landmark:</span>
                    <span class="info-value">Pasay City Health Center (500m away)</span>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="modal-content-section">
                <span class="modal-label">Quick Actions</span>
                <div class="quick-actions">
                    <div class="quick-action-btn" onclick="closeAlertModal('viewAlertModal'); openRespondModal('ALR-00234')">
                        <div class="quick-action-icon"><i class="fas fa-reply"></i></div>
                        <div class="quick-action-label">Send Response</div>
                    </div>
                    <div class="quick-action-btn" onclick="closeAlertModal('viewAlertModal'); openDispatchModal('ALR-00234')">
                        <div class="quick-action-icon"><i class="fas fa-ambulance"></i></div>
                        <div class="quick-action-label">Dispatch Help</div>
                    </div>
                    <div class="quick-action-btn" onclick="window.open('tel:+639123456789')">
                        <div class="quick-action-icon"><i class="fas fa-phone"></i></div>
                        <div class="quick-action-label">Call Sender</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('viewAlertModal')">Close</button>
        </div>
    </div>
</div>

<!-- Respond to Alert Modal -->
<div id="respondModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Respond to Alert</h3>
            <button class="modal-close" onclick="closeAlertModal('respondModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Alert ID</span>
                <div class="modal-value"><strong id="respondAlertId"></strong></div>
            </div>
            
            <div class="form-group">
                <label>Response Type</label>
                <select class="form-input">
                    <option value="">Select response type...</option>
                    <option value="acknowledge">Acknowledge Receipt</option>
                    <option value="investigation">Under Investigation</option>
                    <option value="enroute">Help En Route</option>
                    <option value="onsite">On Site</option>
                    <option value="update">Status Update</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Response Message</label>
                <textarea class="form-input" rows="4" placeholder="Enter your response message to the sender..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Estimated Arrival Time (Optional)</label>
                <input type="time" class="form-input">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('respondModal')">Cancel</button>
            <button class="btn-primary">Send Response</button>
        </div>
    </div>
</div>

<!-- Dispatch Help Modal -->
<div id="dispatchModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Dispatch Emergency Help</h3>
            <button class="modal-close" onclick="closeAlertModal('dispatchModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Alert ID</span>
                <div class="modal-value"><strong id="dispatchAlertId"></strong></div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Select Emergency Service</span>
                <div class="dispatch-options">
                    <label class="dispatch-option">
                        <input type="radio" name="dispatch-service" value="medical">
                        <div class="dispatch-icon"><i class="fas fa-ambulance"></i></div>
                        <div class="dispatch-label">
                            <div class="dispatch-title">Medical/Ambulance</div>
                            <div class="dispatch-desc">Emergency medical services</div>
                        </div>
                    </label>
                    
                    <label class="dispatch-option">
                        <input type="radio" name="dispatch-service" value="fire">
                        <div class="dispatch-icon"><i class="fas fa-fire-extinguisher"></i></div>
                        <div class="dispatch-label">
                            <div class="dispatch-title">Fire Department</div>
                            <div class="dispatch-desc">Fire and rescue services</div>
                        </div>
                    </label>
                    
                    <label class="dispatch-option">
                        <input type="radio" name="dispatch-service" value="police">
                        <div class="dispatch-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="dispatch-label">
                            <div class="dispatch-title">Police</div>
                            <div class="dispatch-desc">Law enforcement</div>
                        </div>
                    </label>
                    
                    <label class="dispatch-option">
                        <input type="radio" name="dispatch-service" value="barangay">
                        <div class="dispatch-icon"><i class="fas fa-users"></i></div>
                        <div class="dispatch-label">
                            <div class="dispatch-title">Barangay Response</div>
                            <div class="dispatch-desc">Local emergency team</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Priority Level</label>
                <select class="form-input">
                    <option value="critical">Critical - Immediate Response</option>
                    <option value="high">High - Urgent</option>
                    <option value="medium">Medium - Priority</option>
                    <option value="low">Low - Routine</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Dispatch Notes</label>
                <textarea class="form-input" rows="3" placeholder="Add any special instructions or notes for the emergency responders..."></textarea>
            </div>
            
            <div class="warning-box">
                <strong>Important</strong>
                <p>Emergency services will be notified immediately and dispatched to the location.</p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('dispatchModal')">Cancel</button>
            <button class="btn-danger">Dispatch Now</button>
        </div>
    </div>
</div>

<!-- Resolve Alert Modal -->
<div id="resolveModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Mark Alert as Resolved</h3>
            <button class="modal-close" onclick="closeAlertModal('resolveModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="success-box">
                <strong>Resolve Alert</strong>
                <p>Mark alert <strong id="resolveAlertId"></strong> as resolved. This will close the alert and move it to history.</p>
            </div>
            
            <div class="form-group">
                <label>Resolution Type</label>
                <select class="form-input">
                    <option value="">Select resolution type...</option>
                    <option value="resolved">Issue Resolved</option>
                    <option value="duplicate">Duplicate Alert</option>
                    <option value="false">False Alarm</option>
                    <option value="withdrawn">Sender Withdrew</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Resolution Notes</label>
                <textarea class="form-input" rows="4" placeholder="Describe how the alert was resolved..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Response Time (minutes)</label>
                <input type="number" class="form-input" placeholder="e.g., 5">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('resolveModal')">Cancel</button>
            <button class="btn-approve">Mark as Resolved</button>
        </div>
    </div>
</div>

<!-- Alert History Modal -->
<div id="historyModal" class="modal-overlay">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Alert History Details</h3>
            <button class="modal-close" onclick="closeAlertModal('historyModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <span class="modal-label">Alert Information</span>
                <div class="info-row">
                    <span class="info-label">Alert ID:</span>
                    <span class="info-value">ALR-00233</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Type:</span>
                    <span class="info-value"><span class="alert-type-badge high">Medical Emergency</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Sender:</span>
                    <span class="info-value">Roberto Flores</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Location:</span>
                    <span class="info-value">Barangay 78, Pasay City</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value"><span class="badge badge-success">Resolved</span></span>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Response Timeline</span>
                <div class="response-timeline">
                    <div class="response-timeline-item">
                        <div class="response-time">October 7, 2025 - 10:30 AM</div>
                        <div class="response-action">Alert received from Roberto Flores</div>
                        <div class="response-note">Medical emergency reported</div>
                    </div>
                    <div class="response-timeline-item">
                        <div class="response-time">October 7, 2025 - 10:31 AM</div>
                        <div class="response-action">Alert acknowledged by Admin</div>
                        <div class="response-note">Response sent to sender</div>
                    </div>
                    <div class="response-timeline-item">
                        <div class="response-time">October 7, 2025 - 10:32 AM</div>
                        <div class="response-action">Ambulance dispatched</div>
                        <div class="response-note">Medical team en route to location</div>
                    </div>
                    <div class="response-timeline-item">
                        <div class="response-time">October 7, 2025 - 10:33 AM</div>
                        <div class="response-action">Alert resolved</div>
                        <div class="response-note">Medical team arrived and provided assistance</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Resolution Details</span>
                <div class="info-row">
                    <span class="info-label">Response Time:</span>
                    <span class="info-value">3 minutes</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Resolved By:</span>
                    <span class="info-value">Admin User</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Resolution Type:</span>
                    <span class="info-value">Issue Resolved</span>
                </div>
                <div class="alert-message-box">
                    <p><strong>Resolution Notes:</strong> Medical team arrived on scene and provided immediate care. Patient stabilized and transported to hospital.</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('historyModal')">Close</button>
            <button class="btn-primary"><i class="fas fa-download"></i> Export Report</button>
        </div>
    </div>
</div>

<!-- Full History Modal -->
<div id="fullHistoryModal" class="modal-overlay">
    <div class="modal" style="max-width: 900px;">
        <div class="modal-header">
            <h3>Complete Alert History</h3>
            <button class="modal-close" onclick="closeAlertModal('fullHistoryModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-content-section">
                <div class="form-group">
                    <label>Filter by Date Range</label>
                    <div style="display: flex; gap: 12px;">
                        <input type="date" class="form-input" value="2025-09-07">
                        <input type="date" class="form-input" value="2025-10-07">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Filter by Type</label>
                    <select class="form-input">
                        <option value="all">All Types</option>
                        <option value="medical">Medical Emergency</option>
                        <option value="fire">Fire</option>
                        <option value="security">Security Threat</option>
                        <option value="accident">Accident</option>
                        <option value="utility">Utility Issue</option>
                        <option value="weather">Weather Alert</option>
                    </select>
                </div>
            </div>
            
            <div class="modal-content-section">
                <span class="modal-label">Alert History Logs</span>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value">145</div>
                        <div class="stat-label">Total Alerts (30 Days)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">138</div>
                        <div class="stat-label">Resolved</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">4.2 min</div>
                        <div class="stat-label">Avg Response Time</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">95%</div>
                        <div class="stat-label">Resolution Rate</div>
                    </div>
                </div>
            </div>
            
            <div class="modal-content-section">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Alert ID</th>
                            <th>Type</th>
                            <th>Sender</th>
                            <th>Date</th>
                            <th>Response Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>ALR-00233</td>
                            <td><span class="alert-type-badge high">Medical</span></td>
                            <td>Roberto Flores</td>
                            <td>2025-10-07</td>
                            <td>3 mins</td>
                            <td><span class="badge badge-success">Resolved</span></td>
                        </tr>
                        <tr>
                            <td>ALR-00232</td>
                            <td><span class="alert-type-badge medium">Flood</span></td>
                            <td>Elena Ramos</td>
                            <td>2025-10-07</td>
                            <td>5 mins</td>
                            <td><span class="badge badge-success">Resolved</span></td>
                        </tr>
                        <tr>
                            <td>ALR-00231</td>
                            <td><span class="alert-type-badge low">Power Outage</span></td>
                            <td>Miguel Torres</td>
                            <td>2025-10-07</td>
                            <td>7 mins</td>
                            <td><span class="badge badge-success">Resolved</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeAlertModal('fullHistoryModal')">Close</button>
            <button class="btn-primary"><i class="fas fa-file-excel"></i> Export All Data</button>
        </div>
    </div>
</div>