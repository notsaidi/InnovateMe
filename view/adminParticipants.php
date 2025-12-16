<?php include "adminHeader.php"; ?>
<div class="admin-wrapper">
    <div class="admin-card">
        <!-- Navigation Grid (Same as Dashboard) -->
        <h2 class="section-title" style="margin-bottom:20px;">Quick Actions</h2>
        <div class="stats-grid"
            style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:15px; margin-bottom: 30px;">
            <a href="../controller/adminControllerd.php?action=list" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:120px; justify-content:center;">
                <div class="stat-icon-box bg-blue"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem;">📅</div>
                <h3 style="font-size:1rem; color:var(--dark); margin-bottom:5px;">Events</h3>
            </a>

            <a href="../controller/adminControllerd.php?action=sponsors" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:120px; justify-content:center;">
                <div class="stat-icon-box bg-green"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem;">🤝</div>
                <h3 style="font-size:1rem; color:var(--dark); margin-bottom:5px;">Sponsors</h3>
            </a>

            <a href="../controller/adminControllerd.php?action=comments" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:120px; justify-content:center;">
                <div class="stat-icon-box bg-orange"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem;">💬</div>
                <h3 style="font-size:1rem; color:var(--dark); margin-bottom:5px;">Comments</h3>
            </a>
        </div>

        <h2 class="section-title"
            style="font-size:1.8rem; margin-bottom:20px; text-align:left; border-top: 1px solid #eee; padding-top: 20px;">
            Participants</h2>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participants as $p): ?>
                    <tr>
                        <td><?= $p["id"] ?></td>
                        <td><?= htmlspecialchars($p["event_title"] ?? 'N/A') ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($p["name"]) ?></td>
                        <td><?= htmlspecialchars($p["email"]) ?></td>
                        <td><?= htmlspecialchars($p["date_inscription"]) ?></td>
                        <td>
                            <a class="btn-action btn-edit"
                                href="../controller/adminControllerd.php?action=editParticipant&id=<?= $p['id'] ?>">Edit</a>
                            <a class="btn-action btn-delete"
                                href="../controller/adminControllerd.php?action=deleteParticipant&id=<?= $p['id'] ?>"
                                onclick="return confirm('Delete participant?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "adminFooter.php"; ?>