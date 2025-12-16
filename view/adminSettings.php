<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card" style="max-width: 1000px; margin: 0 auto;">
        <!-- Navigation Grid -->
        <h2 class="section-title" style="margin-bottom:20px;">Quick Actions</h2>
        <div class="stats-grid"
            style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:15px; margin-bottom: 30px;">


            <a href="../controller/adminControllerd.php?action=profile" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:center; height:120px; justify-content:center; text-align:center;">
                <div class="stat-icon-box"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem; background:#f1f2f6; color:#57606f;">
                    👤</div>
                <h3 style="font-size:1rem; color:var(--dark); margin:0;">Profile</h3>
            </a>

            <a href="../controller/adminControllerd.php?action=settings" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:center; height:120px; justify-content:center; text-align:center;">
                <div class="stat-icon-box"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem; background:#f1f2f6; color:#57606f;">
                    ⚙️</div>
                <h3 style="font-size:1rem; color:var(--dark); margin:0;">Settings</h3>
            </a>
        </div>

        <div class="admin-card" style="max-width: 600px; margin: 0 auto; box-shadow:none; border:none; padding:0;">
            <h2 class="section-title">System Settings</h2>

            <form>
                <h3 style="font-size:1.2rem; margin-bottom:15px; color:var(--dark);">Security</h3>
                <div class="form-group" style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;">Current Password</label>
                    <input type="password" placeholder="Enter current password" class="form-input"
                        style="width:100%; padding:10px; border:1px solid #ddd;">
                </div>

                <div class="form-group" style="margin-bottom:15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;">New Password</label>
                    <input type="password" placeholder="Enter new password" class="form-input"
                        style="width:100%; padding:10px; border:1px solid #ddd;">
                </div>

                <h3 style="font-size:1.2rem; margin-top:20px; margin-bottom:15px; color:var(--dark);">Preferences</h3>
                <div class="form-group" style="margin-bottom:15px;">
                    <label style="display:flex; align-items:center; gap:10px;">
                        <input type="checkbox" checked> Receive Email Notifications
                    </label>
                </div>

                <button type="button" class="btn btn-primary" onclick="alert('Settings saved!')"
                    style="margin-top:10px;">Save Changes</button>
            </form>
        </div>
    </div>

    <?php include "adminFooter.php"; ?>