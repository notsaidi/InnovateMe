<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <h2 class="section-title" style="text-align: left; margin-bottom: 30px;">Edit Participant</h2>

        <form method="post" style="display: flex; flex-direction: column; gap: 20px;">

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($participant['name']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                <?php if(isset($errors["name"])): ?><p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["name"] ?></p><?php endif; ?>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($participant['email']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                <?php if(isset($errors["email"])): ?><p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["email"] ?></p><?php endif; ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Event</label>
                    <select name="eventId" class="filter-select" style="width: 100%; padding: 12px; border-radius: 10px;">
                        <?php foreach($events as $e): ?>
                            <option value="<?= $e['id'] ?>" <?= $e['id']==$participant['eventId']?'selected':'' ?>><?= htmlspecialchars($e['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if(isset($errors["eventId"])): ?><p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["eventId"] ?></p><?php endif; ?>
                </div>

                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Date</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($participant['date_inscription']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["date"])): ?><p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["date"] ?></p><?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-modern btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php include "adminFooter.php"; ?>
