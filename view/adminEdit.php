<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <h2 class="section-title" style="text-align: left; margin-bottom: 30px;">Edit Event</h2>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                <?php if(isset($errors["title"])): ?>
                    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["title"] ?></p>
                <?php endif; ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Date</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($event['date']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["date"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["date"] ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Location</label>
                    <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["location"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["location"] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Image URL</label>
                <input type="text" name="img" value="<?= htmlspecialchars($event['img']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Description</label>
                <textarea name="description" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px; min-height: 150px;"><?= htmlspecialchars($event['description']) ?></textarea>
            </div>

            <div style="margin-top: 20px;">
                <button class="btn-modern btn-primary" type="submit">Update Event</button>
            </div>
        </form>
    </div>
</div>

<?php include "adminFooter.php"; ?>
