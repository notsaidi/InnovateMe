<?php include "adminHeader.php"; ?>

<div class="admin-wrapper">
    <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
        <h2 class="section-title" style="text-align: left; margin-bottom: 30px;">Edit Sponsor</h2>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Company</label>
                    <input type="text" name="company" value="<?= htmlspecialchars($sponsor['company']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["company"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["company"] ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($sponsor['email']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["email"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["email"] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Amount</label>
                <input type="number" name="amount" value="<?= htmlspecialchars($sponsor['amount']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                <?php if(isset($errors["amount"])): ?>
                    <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["amount"] ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Message</label>
                <textarea name="message" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px; min-height: 120px;"><?= htmlspecialchars($sponsor['message']) ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="color: var(--text-muted); margin-bottom: 5px; display: block;">Event</label>
                    <select name="eventId" class="filter-select" style="width: 100%; padding: 12px; border-radius: 10px;">
                        <?php foreach($events as $e): ?>
                            <option value="<?= $e['id'] ?>" <?= $e['id']==$sponsor['eventId']?'selected':'' ?>>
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
                    <input type="date" name="date" value="<?= htmlspecialchars($sponsor['date_sponsoring']) ?>" class="form-input" style="width: 100%; padding: 12px; border-radius: 10px;">
                    <?php if(isset($errors["date"])): ?>
                        <p style="color: #ef4444; font-size: 0.9rem; margin-top: 5px;"><?= $errors["date"] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <button class="btn-modern btn-primary" type="submit">Update Sponsor</button>
            </div>

        </form>
    </div>
</div>

<?php include "adminFooter.php"; ?>
