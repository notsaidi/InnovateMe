<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'headerd.php';
?>

<link rel="stylesheet" href="templatemo-graph-page.css">

<style>
    .events-container {
        max-width: 900px;
        margin: 120px auto 40px auto;
        padding: 20px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(5px);
    }

    .event-item {
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 10px;
        background: linear-gradient(140deg, #0f172a, #1e293b);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .event-title {
        font-size: 1.1rem;
        font-weight: bold;
    }

    .event-actions a {
        margin-left: 12px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        text-decoration: none;
        transition: 0.2s ease-in-out;
        background: #334155;
        color: #fff;
    }

    .event-actions a:hover {
        background: #475569;
    }

    h2 {
        text-align: center;
        color: white;
        margin-bottom: 25px;
    }

    .toast-message {
        position: fixed;
        top: 20px;
        left: 20px;
        background-color: #10b981;
        /* Green */
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
        pointer-events: none;
        font-weight: 500;
    }

    .toast-message.show {
        opacity: 1;
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 2000;
        backdrop-filter: blur(5px);
    }

    .modal-box {
        background: #1e293b;
        padding: 25px;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        color: white;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .modal-actions {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .btn-modal {
        padding: 8px 20px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 500;
        font-size: 0.95rem;
        transition: 0.2s;
    }

    .btn-cancel {
        background: #334155;
        color: #cbd5e1;
    }

    .btn-cancel:hover {
        background: #475569;
        color: white;
    }

    .btn-confirm {
        background: #10b981;
        color: white;
    }

    .btn-confirm:hover {
        background: #059669;
    }
</style>

<div class="events-container">
    <div id="toast" class="toast-message"></div>

    <!-- Confirmation Modal -->
    <div id="confirmation-modal" class="modal-overlay">
        <div class="modal-box">
            <h3 style="margin-bottom:10px; color:#10b981;">Join Event</h3>
            <p style="color:#94a3b8; margin-bottom:20px;">Are you sure you want to participate in this event?</p>
            <div class="modal-actions">
                <button class="btn-modal btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="btn-modal btn-confirm" onclick="confirmJoin()">Yes, Join</button>
            </div>
        </div>
    </div>

    <h2>All Events</h2>
    <div id="events"></div>
</div>

<script>
    // Expose session variables to JS
    const userRole = "<?php echo $_SESSION['user_role'] ?? 'user'; ?>";
    const userEmail = "<?php echo $_SESSION['user_email'] ?? ''; ?>";
    const userName = "<?php echo $_SESSION['user_name'] ?? 'Guest'; ?>";

    async function loadEvents() {
        const r = await fetch("../controller/eventControllerd.php?action=read");
        const data = await r.json();

        document.getElementById("events").innerHTML =
            data.map(e => `
            <div class="event-item">
                <div>
                    <div class="event-title">${e.title} <span style="font-size:0.8em; color:#94a3b8;">(${e.type || 'Other'})</span></div>
                    <div class="event-date">${e.date} &bull; ${e.location}</div>
                </div>
                <div class="event-actions">
                    ${userRole === 'admin' ?
                    `<a href="updateEvent.php?id=${e.id}">Edit</a>
                         <a href="deleteEvent.php?id=${e.id}">Delete</a>`
                    :
                    `<button onclick="joinEvent(${e.id})" style="padding:6px 12px; border-radius:6px; background:#10b981; color:white; border:none; cursor:pointer;">Join</button>`
                }
                </div>
            </div>
        `).join("");
    }

    let pendingEventId = null;

    // Triggered by the "Join" button in the list
    function joinEvent(eventId) {
        if (!userEmail) {
            // Replaced alert with toast as well
            showToast("Please log in to join events.");
            // Or redirect: window.location.href = 'login.php';
            return;
        }
        pendingEventId = eventId;
        document.getElementById('confirmation-modal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('confirmation-modal').style.display = 'none';
        pendingEventId = null;
    }

    // Triggered by "Yes, Join" in the modal
    async function confirmJoin() {
        if (!pendingEventId) return;

        const eventId = pendingEventId;
        closeModal(); // Close immediately to feel responsive

        try {
            const resp = await fetch("../controller/eventControllerd.php?action=join", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    eventId: eventId,
                    name: userName,
                    email: userEmail
                })
            });

            const result = await resp.json();
            if (result.success) {
                showToast("Successfully joined the event!");
            } else {
                showToast("Error: " + (result.message || "Could not join"));
            }
        } catch (err) {
            console.error(err);
            showToast("An error occurred.");
        }
    }

    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.innerText = message;
        toast.classList.add("show");

        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }

    loadEvents();
</script>

<?php include 'footer.php'; ?>