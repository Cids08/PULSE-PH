<!-- Add Announcement Modal -->
<div class="modal-overlay" id="announcement-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Announcement</h3>
            <button class="modal-close" id="close-modal">&times;</button>
        </div>
        <div class="modal-body">
            <form id="announcement-form">
                <div class="form-group">
                    <label for="announcement-title">Title</label>
                    <input type="text" id="announcement-title" class="form-input" placeholder="Enter announcement title" required>
                </div>
                
                <div class="form-group">
                    <label for="announcement-category">Category</label>
                    <select id="announcement-category" class="form-input" required>
                        <option value="">Select category</option>
                        <option value="general">General</option>
                        <option value="emergency">Emergency</option>
                        <option value="event">Event</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="announcement-message">Message</label>
                    <textarea id="announcement-message" class="form-input" rows="5" placeholder="Enter announcement message" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="announcement-date">Date</label>
                    <input type="date" id="announcement-date" class="form-input" required>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" id="cancel-modal">Cancel</button>
            <button class="btn-primary" id="submit-announcement">Post Announcement</button>
        </div>
    </div>
</div>