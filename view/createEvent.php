<?php include 'headerd.php'; ?>

<link rel="stylesheet" href="templatemo-graph-page.css">

<div class="detail-card"
    style="max-width:800px; margin:0 auto; padding:40px; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">

    <h2 class="section-title" style="font-size:2.5rem; margin-bottom:30px; text-align:center;">🚀 Create New Event</h2>

    <div id="responseMessage"
        style="margin-bottom: 20px; display:none; padding: 15px; border-radius: 10px; font-weight: bold; text-align: center;">
    </div>

    <form id="createForm" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">

        <div style="grid-column: 1 / -1;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Event
                Title</label>
            <input type="text" name="title" placeholder="e.g. Innovation Summit 2024" class="form-input"
                style="width:100%; padding:15px; border-radius:12px; border:2px solid var(--border-color); background:var(--bg-dark);">
            <div class="error-msg" id="errorTitle"></div>
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Date</label>
            <input type="date" name="date" class="form-input"
                style="width:100%; padding:15px; border-radius:12px; border:2px solid var(--border-color); background:var(--bg-dark); color:white;">
            <div class="error-msg" id="errorDate"></div>
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Event
                Type</label>
            <select name="type" class="filter-select"
                style="width:100%; padding:15px; border-radius:12px; border:2px solid var(--border-color); background:var(--bg-dark); color:white;">
                <option value="Conference">Conference</option>
                <option value="Workshop">Workshop</option>
                <option value="Meetup">Meetup</option>
                <option value="Webinar">Webinar</option>
                <option value="Other">Other</option>
            </select>
            <div class="error-msg" id="errorType"></div>
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Location</label>
            <input type="text" name="location" placeholder="e.g. Grand Hotel, Tunis (or Online URL)" class="form-input"
                style="width:100%; padding:15px; border-radius:12px; border:2px solid var(--border-color); background:var(--bg-dark);">
            <div class="error-msg" id="errorLocation"></div>
        </div>

        <!-- Image URL with preview assumption handling (simple text input for now as per existing logic) -->
        <div style="grid-column: 1 / -1;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Image URL
                cover</label>
            <input type="text" name="img" placeholder="https://..." class="form-input"
                style="width:100%; padding:15px; border-radius:12px; border:2px solid var(--border-color); background:var(--bg-dark);">
            <div class="error-msg" id="errorImg"></div>
        </div>

        <div style="grid-column: 1 / -1;">
            <label
                style="display:block; margin-bottom:8px; font-weight:600; color:var(--text-muted);">Description</label>
            <textarea name="description" placeholder="Describe the event details..." class="form-input"
                style="width:100%; padding:15px; border-radius:12px; height:150px; border:2px solid var(--border-color); background:var(--bg-dark);"></textarea>
            <div class="error-msg" id="errorDescription"></div>
        </div>

        <div style="grid-column: 1 / -1; margin-top:10px;">
            <button type="submit" class="btn-modern btn-primary"
                style="width:100%; padding:18px; font-size:1.1rem; border-radius:12px;">
                ✨ Create Event
            </button>
        </div>
    </form>

</div>
</div>

<script>
    document.getElementById("createForm").onsubmit = async (e) => {
        e.preventDefault();

        const form = e.target;
        const data = Object.fromEntries(new FormData(form).entries());

        // Clear previous errors
        document.getElementById("errorTitle").textContent = "";
        document.getElementById("errorDate").textContent = "";
        document.getElementById("errorLocation").textContent = "";

        document.getElementById("errorDescription").textContent = "";

        let hasError = false;

        if (!data.title.trim()) {
            document.getElementById("errorTitle").textContent = "Le titre est obligatoire.";
            hasError = true;
        } else if (data.title.length < 1) {
            document.getElementById("errorTitle").textContent = "Le titre doit contenir au moins 1 caractère.";
            hasError = true;
        }

        if (!data.date.trim()) {
            document.getElementById("errorDate").textContent = "La date est obligatoire.";
            hasError = true;
        } else {
            const selectedDate = new Date(data.date);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // ignore time part
            if (selectedDate < today) {
                document.getElementById("errorDate").textContent = "La date ne peut pas être dans le passé.";
                hasError = true;
            }
        }


        if (!data.location.trim()) {
            document.getElementById("errorLocation").textContent = "Le lieu est obligatoire.";
            hasError = true;
        } else if (data.location.length < 3) {
            document.getElementById("errorLocation").textContent = "Le lieu doit contenir au moins 3 caractères.";
            hasError = true;
        }



        if (!data.description.trim()) {
            document.getElementById("errorDescription").textContent = "La description est obligatoire.";
            hasError = true;
        } else if (data.description.length < 1) {
            document.getElementById("errorDescription").textContent = "La description doit contenir au moins 1 caractère.";
            hasError = true;
        }

        if (hasError) return;

        const resp = await fetch("../controller/eventControllerd.php?action=create", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const result = await resp.json();

        const msgDiv = document.getElementById("responseMessage");
        
        if (result.success) {
            form.reset();
            msgDiv.style.display = "block";
            msgDiv.style.background = "rgba(40, 167, 69, 0.1)";
            msgDiv.style.border = "1px solid #28a745";
            msgDiv.style.color = "#28a745";
            msgDiv.innerHTML = "✅ Event created successfully!";
            
            // Auto hide after 3 seconds
            setTimeout(() => { msgDiv.style.display = "none"; }, 3000);
        } else {
            msgDiv.style.display = "block";
            msgDiv.style.background = "rgba(220, 53, 69, 0.1)";
            msgDiv.style.border = "1px solid #dc3545";
            msgDiv.style.color = "#dc3545";
            msgDiv.innerHTML = "❌ Error creating event.";
        }
    };
</script>

<?php include 'footer.php'; ?>