   <?php
include 'header1.php';
include '../controller/IdeaC.php';

$ideaC = new IdeaC();
$categoryStats = $ideaC->countByCategory();
?>

    <section class="analytics-section" id="analytics">
        <div style="margin-bottom: 20px">
        <a href="addideaback.php" class="cta-button" style="background: #004d99; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">
            + Add New Idea
        </a>
    </section>
    <style>
/* Mobile Menu */
.hamburger {
	display:flex;
	flex-direction: column;
	cursor: pointer;
	gap: 6px;
	z-index: 1001;
}

.hamburger span {
	width: 25px;
	height: 3px;
	background: #ffffffff;
	border-radius: 2px;
	transition: all 0.3s ease;
}

.hamburger.active span:nth-child(1) {
	transform: rotate(45deg) translate(10px, 10px);
}

.hamburger.active span:nth-child(2) {
	opacity: 0;
}

.hamburger.active span:nth-child(3) {
	transform: rotate(-45deg) translate(8px, -8px);
}
/* Floating animation */
@keyframes float {
     0%   { transform: translate(0, 0); }
    25%  { transform: translate(10px, -30px); }
    50%  { transform: translate(0, -30px); }
    75%  { transform: translate(-30px, -10px); }
    100% { transform: translate(0, 0); }
}

.cta-button {
    display: inline-block;
    animation: float 3s ease-in-out infinite;
}

.cta-button:hover {
    transform: translateY(-10px);
}
</style>

    <!-- Analytics Section: move here -->
<section class="analytics-section" id="analytics">
    <h2 class="section-title">Analytics</h2>
    
    

    <div style="width: 70%; margin: auto; padding: 30px;">
        <canvas id="categoryChart"></canvas>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>  
    const categoryLabels = [
        <?php foreach ($categoryStats as $row) { echo '"' . $row['category'] . '",'; } ?>
    ];

    const categoryCounts = [
        <?php foreach ($categoryStats as $row) { echo $row['total'] . ','; } ?>
    ];

    /* 🔥 PLACE THIS PART HERE — EXACTLY HERE 🔥 */
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, "rgba(77, 166, 255, 0.4)");
    gradient.addColorStop(1, "rgba(77, 166, 255, 0)");
    /* 🔥 END OF ADDED PART 🔥 */

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: "Most Used Categories",
                data: categoryCounts,
                borderColor: "#4da6ff",
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 0,
                fill: true,
                backgroundColor: gradient
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

    <!-- Dashboard Section -->
<section class="dashboard-section" id="dashboard">
    <section class="reports-section" id="post">
        <div class="dashboard-container">
            <h2 class="section-title">Users Ideas</h2>

            <?php
            $ideaC = new IdeaC();
            $list = $ideaC->listIdea(); // fetch all ideas
            ?>

            <table style="width: 100%; border-collapse: collapse; font-size: 18px;">
                <thead style="background-color: #4da6ff; color: white; font-size: 20px;">
                    <tr>
                        <th style="padding: 15px; border: 1px solid #ccc;">Title</th>
                        <th style="padding: 15px; border: 1px solid #ccc;">Category</th>
                        <th style="padding: 15px; border: 1px solid #ccc;">Description</th>
                        <th style="padding: 15px; border: 1px solid #ccc;">Date</th>
                        <th style="padding: 15px; border: 1px solid #ccc;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $p) { ?>
                        <tr>
                            <td style="padding: 15px; border: 1px solid #ccc;"><?= htmlspecialchars($p['title']) ?></td>
                            <td style="padding: 15px; border: 1px solid #ccc;"><?= htmlspecialchars($p['category']) ?></td>
                            <td style="padding: 15px; border: 1px solid #ccc; max-width: 400px;"><?= nl2br(htmlspecialchars($p['description'])) ?></td>
                            <td style="padding: 15px; border: 1px solid #ccc;"><?= htmlspecialchars($p['created_at']) ?></td>
                            <td style="padding: 15px; border: 1px solid #ccc;">
                                <a href="updateIdeaback.php?id=<?= $p['id'] ?>" class="blue-btn" style="margin-bottom:5px; display:inline-block;">Update</a>
                                <a href="deleteIdeaback.php?id=<?= $p['id'] ?>" class="blue-btn" style="display:inline-block;">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </section>
</section>

<style>
/* Keep your blue button style */
.blue-btn {
    background-color: #4da6ff;
    color: white;
    padding: 12px 20px; /* bigger buttons */
    border: none;
    border-radius: 30px;
    text-decoration: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background 0.3s, transform 0.2s;
}

.blue-btn:hover {
    background-color: #80c1ff;
    transform: translateY(-2px);
}
</style>

    <style>
/* Glow for Add New Idea link */
.cta-button {
    box-shadow: 0 0 8px rgba(0, 77, 153, 0.8); /* dark blue glow, always visible */
    transition: all 0.2s ease;
}

/* Hover effect */
.cta-button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px rgba(0, 77, 153, 1); /* stronger glow on hover */
}
</style>
    


    <!-- Reports Section -->
    <section class="reports-section" id="reports">
        <!-- ...reports content... -->
    </section>
     </div>
     <script>
document.getElementById("toggleSidebar").addEventListener("click", function () {
    document.querySelector(".sidebar").classList.toggle("collapsed");
});

</script>


        <?php include 'footer.php'; ?>


 

