<?php include 'headerd.php'; ?>

<link rel="stylesheet" href="templatemo-graph-page.css">

<div class="container" style="padding-top:100px; padding-bottom:60px;">

    <div class="detail-card" style="max-width:700px; margin:0 auto;">
        <h2 class="section-title" style="margin-bottom:20px;">Edit Event</h2>

        <form id="formUpdate" style="display:flex; flex-direction:column; gap:15px;"><!-- Filled dynamically --></form>
    </div>
</div>

<script>
    const id = new URLSearchParams(location.search).get("id");

    async function load() {
        const r = await fetch("../controller/eventControllerd.php?action=read&id=" + id);
        const ev = await r.json();

        document.getElementById("formUpdate").innerHTML = `
        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Title</label>
            <input type="text" name="title" value="${ev.title}" class="form-input" style="width:100%; padding:14px; border-radius:10px;">
            <div class="error" id="err-title" style="color:#ff6b6b; font-size:0.9rem; margin-top:5px;"></div>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Date</label>
            <input type="date" name="date" value="${ev.date}" class="form-input" style="width:100%; padding:14px; border-radius:10px;">
            <div class="error" id="err-date" style="color:#ff6b6b; font-size:0.9rem; margin-top:5px;"></div>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Location</label>
            <input type="text" name="location" value="${ev.location}" class="form-input" style="width:100%; padding:14px; border-radius:10px;">
            <div class="error" id="err-location" style="color:#ff6b6b; font-size:0.9rem; margin-top:5px;"></div>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Image URL</label>
            <input type="text" name="img" value="${ev.img}" class="form-input" style="width:100%; padding:14px; border-radius:10px;">
            <div class="error" id="err-img" style="color:#ff6b6b; font-size:0.9rem; margin-top:5px;"></div>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Type</label>
            <select name="type" id="typeInput" class="filter-select" style="width:100%; padding:14px; border-radius:10px;">
                <option value="Conference">Conference</option>
                <option value="Workshop">Workshop</option>
                <option value="Meetup">Meetup</option>
                <option value="Webinar">Webinar</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:0.9rem;">Description</label>
            <textarea name="description" class="form-input" style="width:100%; padding:14px; border-radius:10px; height:120px;">${ev.description}</textarea>
            <div class="error" id="err-description" style="color:#ff6b6b; font-size:0.9rem; margin-top:5px;"></div>
        </div>

        <button type="submit" class="btn-modern btn-primary" style="margin-top:10px;">Update Event</button>
    `;
        document.getElementById("typeInput").value = ev.type || "Other";
    }

    function validate(data) {
        let valid = true;

        // Reset messages
        document.querySelectorAll(".error").forEach(el => el.textContent = "");

        // Title
        if (!data.title.trim()) {
            document.getElementById("err-title").textContent = "Title is required.";
            valid = false;
        }

        // Date (must be today or future)
        if (!data.date) {
            document.getElementById("err-date").textContent = "Date is required.";
            valid = false;
        } else {
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const selectedDate = new Date(data.date);

            if (selectedDate < today) {
                document.getElementById("err-date").textContent = "Date must be today or a future date.";
                valid = false;
            }
        }

        // Location
        if (data.location.length < 3) {
            document.getElementById("err-location").textContent = "Location must be at least 3 characters.";
            valid = false;
        }

        // Image URL
        if (!data.img.trim()) {
            document.getElementById("err-img").textContent = "Image URL is required.";
            valid = false;
        }

        // Description
        if (data.description.length < 10) {
            document.getElementById("err-description").textContent = "Description must be at least 10 characters.";
            valid = false;
        }

        return valid;
    }


    document.addEventListener("submit", async (e) => {
        if (e.target.id !== "formUpdate") return;
        e.preventDefault();

        const data = Object.fromEntries(new FormData(e.target).entries());

        // Validate before sending
        if (!validate(data)) {
            return;
        }

        const resp = await fetch("../controller/eventControllerd.php?action=update&id=" + id, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const res = await resp.json();

        if (res.success) {
            alert("Event updated!");
            window.location.href = "readEvents.php";
        } else {
            alert("Update failed!");
        }
    });

    load();
</script>

<?php include 'footer.php'; ?>