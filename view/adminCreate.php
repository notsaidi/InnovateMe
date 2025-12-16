<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card">
        <h2 class="section-title">Create New Event</h2>

        <form method="POST">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" placeholder="Event Title">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" placeholder="Event Location">
                </div>
            </div>

            <div class="form-group">
                <label>Event Type</label>
                <select name="type" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="Conference">Conference</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Meetup">Meetup</option>
                    <option value="Webinar">Webinar</option>
                    <option value="Other" selected>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="img" placeholder="http://example.com/image.jpg">
                <small style="color: #666; font-size: 0.8em; margin-top: 5px; display: block;">Leave empty to
                    auto-generate from description using AI ✨</small>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" placeholder="Event details..."></textarea>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Event
                </button>
                <a href="../controller/adminControllerd.php?action=list" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include "adminFooter.php"; ?>