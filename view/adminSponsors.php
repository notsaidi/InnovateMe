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

            <a href="../controller/adminControllerd.php?action=participants" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:120px; justify-content:center;">
                <div class="stat-icon-box bg-purple"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem;">👥</div>
                <h3 style="font-size:1rem; color:var(--dark); margin-bottom:5px;">Participants</h3>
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
            Sponsors</h2>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sponsors as $s): ?>
                    <tr>
                        <td><?= $s["id"] ?></td>
                        <td><?= htmlspecialchars($s["event_title"] ?? 'N/A') ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($s["company"]) ?></td>
                        <td><?= htmlspecialchars($s["email"]) ?></td>
                        <td><?= htmlspecialchars($s["amount"]) ?> DT</td>
                        <td>
                            <div style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars($s["message"]) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($s["date_sponsoring"]) ?></td>
                        <td>
                            <a class="btn-action btn-edit"
                                href="../controller/adminControllerd.php?action=editSponsor&id=<?= $s['id'] ?>">Edit</a>
                            <a class="btn-action btn-delete"
                                href="../controller/adminControllerd.php?action=deleteSponsor&id=<?= $s['id'] ?>"
                                onclick="return confirm('Delete sponsor?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "adminFooter.php"; ?>