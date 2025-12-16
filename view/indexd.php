<?php include 'headerd.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']); // Assuming user_id is set upon login
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; // Adjust key as per AuthController
$userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
?>
<!-- Inline styles removed in favor of attributes in assets/css/custom-theme.css -->

<!-- Inline styles removed in favor of attributes in assets/css/custom-theme.css -->


<!-- SPONSOR MODAL -->
<!-- SPONSOR MODAL -->
<div id="sponsorModal" class="modal-overlay"
    style="display:none; position:fixed; inset:0; align-items:center; justify-content:center; z-index:99999;">
    <div class="modal-content" style="padding:30px; width:400px; border-radius:20px; animation:pop 0.3s ease;">
        <h3 class="section-title" style="font-size:1.8rem; text-align:left; margin-bottom:20px;">Become a Sponsor</h3>

        <input type="text" id="sp_company" placeholder="Company Name" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;">
        <div id="sp_company_error" class="error-msg"></div>

        <input type="email" id="sp_email" placeholder="Email Address" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;">
        <div id="sp_email_error" class="error-msg"></div>

        <input type="number" id="sp_amount" placeholder="Sponsorship Amount (DT)" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;">
        <div id="sp_amount_error" class="error-msg"></div>

        <textarea id="sp_message" placeholder="Message" rows="3" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;"></textarea>
        <div id="sp_message_error" class="error-msg"></div>

        <div style="display:flex; gap:10px; margin-top:15px;">
            <button id="sp_submit" class="btn-modern btn-primary" style="flex:1;">Send Request</button>
            <button onclick="closeSponsorModal()" class="btn-modern btn-outline" style="flex:1;">Cancel</button>
        </div>
    </div>
</div>

<!-- JOIN MODAL -->
<div id="joinModal" class="modal-overlay"
    style="display:none; position:fixed; inset:0; align-items:center; justify-content:center; z-index:99999;">
    <div class="modal-content" style="padding:30px; width:380px; border-radius:20px; animation:pop 0.3s ease;">
        <h3 class="section-title" style="font-size:1.8rem; text-align:left; margin-bottom:20px;">Join Event</h3>

        <input type="text" id="join_name" placeholder="Full Name" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;">
        <div id="join_name_error" class="error-msg"></div>

        <input type="email" id="join_email" placeholder="Email Address" class="form-input"
            style="width:100%; padding:12px; border-radius:10px; margin-bottom:5px;">
        <div id="join_email_error" class="error-msg"></div>

        <div style="display:flex; gap:10px; margin-top:15px;">
            <button id="join_submit" class="btn-modern btn-primary" style="flex:1;">Join Now</button>
            <button onclick="closeJoinModal()" class="btn-modern btn-outline" style="flex:1;">Cancel</button>
        </div>
    </div>
</div>

<section class="hero-modern" id="home">
    <div class="container">
        <h1 class="hero-title">
            <br> <span>welcome to our web site</span>
        </h1>
        <p class="hero-desc">
            events and management
        </p>
        <div class="hero-buttons">
            <a href="#events" class="btn-modern btn-primary">Browse Events</a>
            <a href="../controller/adminController.php" class="btn-modern btn-outline">Admin Panel</a>
        </div>
        <div style="margin-top: 30px; display:flex; justify-content:center; gap:10px;">
            <a href="../view/readEvents.php"
                style="color:var(--text-muted); font-size:0.9rem; text-decoration:underline;">View All Events</a>
            <a href="../view/createEvent.php" id="createEventLink"
                style="color:var(--text-muted); font-size:0.9rem; text-decoration:underline;">Create New</a>
        </div>
    </div>
</section>

<section id="events" style="padding:80px 0; background:var(--bg-darker);">
    <div class="container">
        <h2 class="section-title">
            ⚡ Upcoming Events ⚡
        </h2>
        <p class="section-subtitle">
            Choose an event and click <strong>Join</strong> to register.
        </p>
        <div class="filters-container">
            <select id="sortEvents" class="filter-select">
                <option value="date_desc">Newest First</option>
                <option value="date_asc">Oldest First</option>
                <option value="title_asc">Title A-Z</option>
            </select>
            <select id="filterType" class="filter-select">
                <option value="">All Types</option>
                <option value="Conference">Conference</option>
                <option value="Workshop">Workshop</option>
                <option value="Meetup">Meetup</option>
                <option value="Webinar">Webinar</option>
                <option value="Other">Other</option>
            </select>
            <input type="text" id="filterSponsor" placeholder="Filter by Sponsor" class="filter-input">
            <button onclick="loadEvents()" class="btn-filter">Filter</button>
        </div>

        <div id="eventsGrid" class="events-grid">
            <!-- Events will be loaded here via JS -->
        </div>
    </div>
</section>

<script>
    let events = [];
    let currentEventSponsor = null;
    let currentEventJoin = null;

    const eventsGrid = document.getElementById('eventsGrid');


    // Removed local showToast function, using showGlobalToast from headerd.php


    async function loadEvents() {
        const sort = document.getElementById('sortEvents').value;
        const type = document.getElementById('filterType').value;
        const sponsor = document.getElementById('filterSponsor').value;

        const params = new URLSearchParams({ action: "read", sort, type, sponsor });
        const resp = await fetch("../controller/eventControllerd.php?" + params.toString(), { cache: "no-store" });
        events = await resp.json();
        renderEvents();
    }
    loadEvents();

    function closeSponsorModal() { document.getElementById("sponsorModal").style.display = "none"; }
    function closeJoinModal() { document.getElementById("joinModal").style.display = "none"; }

    // User Data from PHP
    const currentUser = {
        name: "<?= $userName ?? '' ?>",
        email: "<?= $userEmail ?? '' ?>",
        isLoggedIn: <?= $isLoggedIn ? 'true' : 'false' ?>
    };

    function openJoinModal(id) {
        if (!currentUser.isLoggedIn) {
            showGlobalToast("Please log in to join an event.");
            setTimeout(() => {
                window.location.href = "../view/indexe.php";
            }, 1500);
            return;
        }
        currentEventJoin = id;
        document.getElementById("joinModal").style.display = "flex";

        // Auto-fill (isLoggedIn is true)
        document.getElementById("join_name").value = currentUser.name;
        document.getElementById("join_email").value = currentUser.email;
    }

    // Restrict Create Event Link
    const createEventLink = document.getElementById('createEventLink');
    if (createEventLink) {
        createEventLink.addEventListener('click', function (e) {
            if (!currentUser.isLoggedIn) {
                e.preventDefault();
                showGlobalToast("Please log in to create an event. 📅");
                setTimeout(() => window.location.href = "../view/indexe.php", 1500);
            }
        });
    }

    document.getElementById("sp_submit").addEventListener("click", async () => {
        sp_company_error.textContent = ""; sp_email_error.textContent = ""; sp_amount_error.textContent = ""; sp_message_error.textContent = "";
        let hasError = false;
        if (sp_company.value.trim().length < 3) { sp_company_error.textContent = "Nom trop court"; hasError = true; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(sp_email.value.trim())) { sp_email_error.textContent = "Email invalide"; hasError = true; }
        if (isNaN(parseFloat(sp_amount.value)) || parseFloat(sp_amount.value) <= 0) { sp_amount_error.textContent = "Montant invalide"; hasError = true; }
        if (sp_message.value.trim().length < 5) { sp_message_error.textContent = "Message trop court"; hasError = true; }
        if (hasError) return;
        const resp = await fetch("../controller/eventControllerd.php?action=sponsor", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ eventId: currentEventSponsor, company: sp_company.value, email: sp_email.value, amount: sp_amount.value, message: sp_message.value })
        });
        const data = await resp.json();
        if (data.success) { showGlobalToast("Sponsoring envoyé ✔"); closeSponsorModal(); }
    });

    document.getElementById("join_submit").addEventListener("click", async () => {
        join_name_error.textContent = ""; join_email_error.textContent = "";
        let hasError = false;
        if (join_name.value.trim().length < 3) { join_name_error.textContent = "Nom trop court"; hasError = true; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(join_email.value.trim())) { join_email_error.textContent = "Email invalide"; hasError = true; }
        if (hasError) return;
        const resp = await fetch('../controller/eventControllerd.php?action=join', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ eventId: currentEventJoin, name: join_name.value, email: join_email.value })
        });
        const data = await resp.json();
        if (data.success) { closeJoinModal(); showGlobalToast('🎉 Inscription réussie !'); join_name.value = ""; join_email.value = ""; }
    });

    function renderEvents() {
        eventsGrid.innerHTML = '';
        events.forEach(ev => {
            const card = document.createElement('article');
            card.className = 'event-card';

            // Prepare comments HTML
            let commentsHtml = '';
            if (ev.comments && ev.comments.length > 0) {
                commentsHtml = '<div class="comments-section">';
                commentsHtml += '<h4 style="font-size:14px; color:#94a3b8; margin-bottom:5px;">Comments:</h4>';
                ev.comments.forEach(c => {
                    commentsHtml += `
                    <div class="comment-item">
                        <strong style="color:var(--primary);">${c.name}</strong> 
                        <span style="color:#fbbf24;">${'★'.repeat(c.rating)}</span>:
                        <span style="font-style:italic;">"${c.comment}"</span>
                    </div>`;
                });
                commentsHtml += '</div>';
            }

            card.innerHTML = `
            <img src="${ev.img}" alt="${ev.title}" class="event-img">
            <div class="card-content">
                <h3 class="event-title">${ev.title}</h3>
                <div class="event-meta">
                     <span>📅 ${ev.date}</span>
                     <span>📍 ${ev.location}</span>
                </div>
                <div class="event-desc">${ev.description}</div>
                <div class="card-actions">
                    <button class="btn-card btn-join-card" data-id="${ev.id}">Join Event</button>
                    <button class="btn-card btn-secondary-card btn-details" data-id="${ev.id}">Details</button>
                    <button class="btn-card btn-secondary-card btn-sponsor" data-id="${ev.id}">Sponsor</button>
                </div>
                ${commentsHtml}
            </div>
        `;
            eventsGrid.appendChild(card);
        });

        document.querySelectorAll('.btn-join-card').forEach(btn => btn.addEventListener('click', () => openJoinModal(btn.dataset.id)));

        document.querySelectorAll('.btn-details').forEach(btn => btn.addEventListener('click', () => {
            const eventId = btn.dataset.id;
            window.location.href = `eventDetails.php?id=${eventId}`;
        }));

        document.querySelectorAll('.btn-sponsor').forEach(btn => btn.addEventListener('click', () => {
            currentEventSponsor = btn.dataset.id;
            document.getElementById("sponsorModal").style.display = "flex";
        }));
    }
</script>

<?php include 'footer.php'; ?>