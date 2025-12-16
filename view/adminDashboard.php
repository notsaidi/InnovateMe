<?php include "adminHeader.php"; ?>
<div class="admin-wrapper">
    <div class="admin-card">
        <h1 class="section-title" style="text-align:left; margin-bottom:10px;"></h1>
        <p style="color:var(--text-muted); font-size:1.1rem; margin-bottom:30px;"></p>

        <!-- Stats (Mock data for now, ideally fetched from DB) -->
        <!-- Launchpad/Grid Navigation -->
        <h2 class="section-title" style="margin-bottom:20px;">Quick Actions</h2>
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">

            <a href="../controller/adminControllerd.php?action=list" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box bg-blue" style="margin-bottom:15px; width:60px; height:60px; font-size:2rem;">
                    📅</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Events</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">Manage all events</p>
            </a>

            <a href="../controller/adminControllerd.php?action=participants" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box bg-purple"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem;">👥</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Participants</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">View registrations</p>
            </a>

            <a href="../controller/adminControllerd.php?action=sponsors" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box bg-green"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem;">🤝</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Sponsors</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">Manage partnerships</p>
            </a>

            <a href="../controller/adminControllerd.php?action=comments" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box bg-orange"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem;">💬</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Comments</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">Moderate feedback</p>
            </a>

            <a href="../view/offre.php" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box bg-blue"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem; background:rgba(235, 59, 90, 0.1); color:#eb3b5a;">
                    💰</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Offers</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">Special offers</p>
            </a>

            <a href="../controller/adminControllerd.php?action=profile" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem; background:#f1f2f6; color:#57606f;">
                    👤</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Profile</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">My account</p>
            </a>

            <a href="../controller/adminControllerd.php?action=settings" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:160px; justify-content:center;">
                <div class="stat-icon-box"
                    style="margin-bottom:15px; width:60px; height:60px; font-size:2rem; background:#f1f2f6; color:#57606f;">
                    ⚙️</div>
                <h3 style="font-size:1.2rem; color:var(--dark); margin-bottom:5px;">Settings</h3>
                <p style="font-size:0.9rem; color:var(--text-muted);">System config</p>
            </a>
        </div>
    </div>
</div>
<?php include "adminFooter.php"; ?>