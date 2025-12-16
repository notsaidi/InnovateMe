<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <h2 class="section-title" style="text-align: left; margin-bottom: 30px;">Edit Comment</h2>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($comment['name']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                <?php if(isset($errors["name"])): ?>
                    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["name"] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Rating (1-5)</label>
                <select name="rating" class="filter-select" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $i == $comment['rating'] ? 'selected' : '' ?>>
                            <?= $i ?> ⭐
                        </option>
                    <?php endfor; ?>
                </select>
                <?php if(isset($errors["rating"])): ?>
                    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["rating"] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Comment</label>
                <textarea name="comment" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px; min-height: 120px;"><?= htmlspecialchars($comment['comment']) ?></textarea>
                <?php if(isset($errors["comment"])): ?>
                    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["comment"] ?></p>
                <?php endif; ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Event</label>
                    <select name="eventId" class="filter-select" style="width: 100%; padding: 12px; border-radius: 10px;">
                        <?php foreach($events as $e): ?>
                            <option value="<?= $e['id'] ?>" <?= $e['id'] == $comment['eventId'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if(isset($errors["eventId"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["eventId"] ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Date</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($comment['date_commented']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["date"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["date"] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-modern btn-primary">Save Changes</button>
            </div>

        </form>
    </div>
</div>

<?php include "adminFooter.php"; ?>
