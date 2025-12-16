<?php
include 'headerd.php';
require_once '../config.php';

$db = config::getConnexion(); // existing DB connection

$eventId = $_GET['id'] ?? null;
if (!$eventId) {
    echo "<p style='color:white; text-align:center; font-size:18px; margin-top:100px;'>Événement introuvable.</p>";
    include 'footer.php';
    exit;
}

// Fetch the event
$stmt = $db->prepare("SELECT * FROM events WHERE id = :id");
$stmt->execute(['id' => $eventId]);
$event = $stmt->fetch();

if (!$event) {
    echo "<p style='color:white; text-align:center; font-size:18px; margin-top:100px;'>Événement introuvable.</p>";
    include 'footer.php';
    exit;
}
?>


<div class="detail-container">
    <div class="detail-card">

        <!-- Event Title -->
        <h1 class="detail-title">
            <?= htmlspecialchars($event['title']) ?>
        </h1>

        <!-- Event Info -->
        <div class="detail-info">
            <span>📅 <strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></span>
            <span>📍 <strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></span>
        </div>

        <!-- Event Image -->
        <img src="<?= htmlspecialchars($event['img']) ?>" alt="<?= htmlspecialchars($event['title']) ?>"
            class="detail-img">

        <!-- Event Details -->
        <div class="detail-desc">
            <?= nl2br(htmlspecialchars($event['description'])) ?>
        </div>

        <!-- Back Button -->
        <div style="text-align:center; margin-top:30px; display:flex; gap:10px; justify-content:center;">
            <a href="indexd.php" class="btn-modern btn-outline">
                ← Back to Events
            </a>
            <button id="shareParams" class="btn-modern btn-share">
                Share Event 🔗
            </button>
        </div>
    </div>

    <!-- COMMENTS SECTION -->
    <h2 class="section-title" style="margin-top:60px; font-size:2rem; text-align:left;">Comments & Reviews</h2>

    <div id="commentsBox" style="margin-top:30px;"></div>

    <h3 style="margin-top:40px; margin-bottom:20px; color:#fff;">Leave a Review</h3>
    <div class="detail-card" style="padding:30px; background:var(--bg-dark);">

        <input id="c_name" type="text" placeholder="Your Name" class="form-input"
            style="width:100%; padding:14px; margin-bottom:15px; border-radius:10px;">

        <select id="c_rating" class="filter-select"
            style="width:100%; padding:14px; margin-bottom:15px; border-radius:10px;">
            <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
            <option value="4">⭐⭐⭐⭐ - Good</option>
            <option value="3">⭐⭐⭐ - Average</option>
            <option value="2">⭐⭐ - Poor</option>
            <option value="1">⭐ - Terrible</option>
        </select>

        <textarea id="c_comment" placeholder="Your experience..." class="form-input"
            style="width:100%; padding:14px; border-radius:10px; height:120px; margin-bottom:20px;"></textarea>

        <button id="submitComment" class="btn-modern btn-primary" style="width:100%;">
            Post Comment
        </button>
    </div>
</div>

<script>
    const eventId = <?= $eventId ?>;

    async function loadComments() {
        const resp = await fetch("../controller/eventControllerd.php?action=getComments&eventId=" + eventId);
        const comments = await resp.json();

        const box = document.getElementById("commentsBox");
        box.innerHTML = "";

        comments.forEach(c => {
            box.innerHTML += `
            <div class="comment-box">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                     <strong style="color:var(--primary); font-size:1.1rem;">${c.name}</strong>
                     <div class="rating-stars">${"⭐".repeat(c.rating)}</div>
                </div>
                <p style="color:#cbd5e1; line-height:1.6;">${c.comment}</p>
                <small style="color:#64748b; margin-top:10px; display:block;">${c.date_commented}</small>
            </div>
        `;
        });
    }

    document.getElementById("submitComment").addEventListener("click", async () => {
        const data = {
            eventId: eventId,
            name: c_name.value,
            rating: c_rating.value,
            comment: c_comment.value
        };

        const resp = await fetch("../controller/eventControllerd.php?action=comment", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const res = await resp.json();

        if (res.success) {
            c_name.value = "";
            c_comment.value = "";
            loadComments();
        }
    });

    loadComments();

    document.getElementById("shareParams").addEventListener("click", async () => {
        if (navigator.share) {
            try {
                await navigator.share({
                    title: '<?= htmlspecialchars($event['title']) ?>',
                    text: 'Check out this event: <?= htmlspecialchars($event['title']) ?>',
                    url: window.location.href
                });
                console.log('Event shared successfully');
            } catch (err) {
                console.error('Error sharing:', err);
            }
        } else {
            // Fallback
            alert("Sharing not supported on this browser/device.");
        }
    });
</script>


<?php include 'footer.php'; ?>