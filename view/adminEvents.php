<?php
if (!isset($events)) {
    header("Location: ../controller/adminControllerd.php?action=list");
    exit;
}
include "adminHeader.php";
?>

<div class="admin-wrapper">
    <div class="admin-card">
        <!-- Navigation Grid (Same as Dashboard) -->
        <h2 class="section-title" style="margin-bottom:20px;">Quick Actions</h2>
        <div class="stats-grid"
            style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:15px; margin-bottom: 30px;">
            <a href="../controller/adminControllerd.php?action=participants" class="stat-card"
                style="text-decoration:none; flex-direction:column; align-items:flex-start; height:120px; justify-content:center;">
                <div class="stat-icon-box bg-purple"
                    style="margin-bottom:10px; width:40px; height:40px; font-size:1.5rem;">👥</div>
                <h3 style="font-size:1rem; color:var(--dark); margin-bottom:5px;">Participants</h3>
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

        <div
            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-top: 1px solid #eee; padding-top: 20px;">
            <h2 class="section-title" style="font-size:1.8rem; margin:0;">Manage Events</h2>
            <!-- Button moved to FAB -->
        </div>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td><?= $ev["id"] ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($ev["title"]) ?></td>
                        <td><?= htmlspecialchars($ev["date"]) ?></td>
                        <td><?= htmlspecialchars($ev["location"]) ?></td>
                        <td>
                            <a class="btn btn-edit"
                                href="../controller/adminControllerd.php?action=edit&id=<?= $ev['id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a class="btn btn-delete"
                                href="../controller/adminControllerd.php?action=delete&id=<?= $ev['id'] ?>"
                                onclick="confirmDelete(event, this.href)">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Floating Action Button for Add Event -->
<a href="../controller/adminControllerd.php?action=create" class="fab" title="Add New Event"
    style="position:fixed; bottom:40px; right:40px; width:60px; height:60px; background:var(--primary); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:30px; text-decoration:none; box-shadow:0 5px 20px rgba(0,0,0,0.2); z-index:9999;">+</a>

<!-- Custom Delete Confirmation Modal -->
<div id="deleteModal"
    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(5px);">
    <div
        style="background:white; padding:30px; border-radius:15px; width:400px; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.2); animation: popIn 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);">
        <div
            style="width:70px; height:70px; background:#fff1f0; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
            <i class="fas fa-trash-alt" style="font-size:30px; color:#ff4d4f;"></i>
        </div>
        <h3 style="margin-bottom:10px; color:#2d3436; font-size: 1.5rem;">Delete Event?</h3>
        <p style="color:#636e72; margin-bottom:25px; line-height: 1.5;">
            Are you sure you want to delete this event?<br>
            <span style="font-size:0.9em; color:#ff4d4f;">This action cannot be undone.</span>
        </p>
        <div style="display:flex; justify-content:center; gap:15px;">
            <button onclick="closeDeleteModal()"
                style="background:#f1f2f6; border:none; padding:12px 24px; border-radius:10px; cursor:pointer; font-weight:600; color:#57606f; transition:all 0.2s;">
                Cancel
            </button>
            <a id="confirmDeleteBtn" href="#"
                style="background:#ff4d4f; color:white; padding:12px 24px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-block; transition:all 0.2s; box-shadow: 0 4px 15px rgba(255, 77, 79, 0.3);">
                Yes, delete
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes popIn {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    function confirmDelete(e, url) {
        e.preventDefault();
        document.getElementById('confirmDeleteBtn').href = url;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
<?php include "adminFooter.php"; ?>