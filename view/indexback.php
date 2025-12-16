<?php
/**
 * File: indexback.php
 * Purpose: Admin Side - Dashboard & Idea Management
 */
include '../controller/IdeaC.php';
$ideaC = new IdeaC();
$categoryStats = $ideaC->countByCategory();
$monthStats = $ideaC->countByMonth();
$list = $ideaC->listIdea()->fetchAll();

// Calculate total ideas for stats
$totalIdeas = count($list);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'adminHeader.php'; ?>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .charts-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
            max-height: 400px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s;
        }

        .stat-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Ensure table card styling matches */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>

<body>

    <!-- Admin Wrapper is now handled by header structure partially, but let's ensure content area -->
    <!-- adminHeader.php opens: <div class="main-content"> ... <div id="content-area"> -->

    <!-- DASHBOARD OVERVIEW -->
    <h2 class="section-title" style="margin-bottom: 20px;">Dashboard Overview</h2>

    <div class="stats-grid"
        style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px;">
        <div class="stat-card">
            <div class="stat-info">
                <h3><?= $totalIdeas ?></h3>
                <p>Total Ideas Posted</p>
            </div>
            <div class="stat-icon-box bg-blue" style="background: rgba(16, 122, 204, 0.1); color: #107acc;">💡</div>
        </div>
    </div>

    <!-- ANALYTICS GRID: RANKING + CATEGORY CHART -->
    <div class="charts-container">

        <!-- TOP VOTED IDEAS RANKING -->
        <div class="table-card" style="margin: 0; display: flex; flex-direction: column; overflow: hidden;">
            <div class="section-title" style="flex-shrink: 0; margin-bottom: 20px; font-weight: 600;">Top Voted Ideas
            </div>
            <div style="overflow-y: auto; flex-grow: 1;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">
                                Rank</th>
                            <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">
                                Title</th>
                            <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">
                                Category</th>
                            <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">
                                Votes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $topIdeas = $ideaC->getTopVotedIdeas(5);
                        $rank = 1;
                        foreach ($topIdeas as $idea) {
                            ?>
                            <tr>
                                <td
                                    style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; color: #107acc;">
                                    #<?= $rank++ ?></td>
                                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                    <?= htmlspecialchars($idea['title']) ?></td>
                                <td style="padding: 15px; border-bottom: 1px solid #eee;"><span class="category-badge"
                                        style="background: #eef2f7; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500; color: #555;"><?= htmlspecialchars($idea['category']) ?></span>
                                </td>
                                <td style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold;">
                                    <?= $idea['votes'] ?> <span style="color: #20bf6b;">👍</span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CATEGORY CHART -->
        <div class="chart-card"
            style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03); height: 100%; display: flex; flex-direction: column;">
            <div class="section-title" style="margin-bottom: 20px; font-weight: 600;">Ideas per Category</div>
            <div style="flex-grow:1; position: relative; min-height: 0;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

    </div>

    <!-- RECENT IDEAS TABLE SECTION -->
    <div class="table-card">
        <div class="section-title" style="margin-bottom: 20px; font-weight: 600;">Recent Ideas</div>
        <table id="recentIdeasTable" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Title</th>
                    <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Category
                    </th>
                    <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Description
                    </th>
                    <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Date</th>
                    <th style="text-align: left; padding: 15px; color: #888; border-bottom: 1px solid #eee;">Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $p) { ?>
                    <tr>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;">
                            <div class="text-box"
                                style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 8px 12px; border-radius: 8px;">
                                <?= htmlspecialchars($p['title']) ?></div>
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;"><?= htmlspecialchars($p['category']) ?>
                        </td>
                        <td
                            style="padding: 15px; border-bottom: 1px solid #eee; max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            <div class="text-box"
                                style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 8px 12px; border-radius: 8px;">
                                <?= htmlspecialchars($p['description']) ?>
                            </div>
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;">
                            <?= htmlspecialchars(date('M d, Y H:i:s', strtotime($p['created_at']))) ?></td>
                        <td class="action-links" style="padding: 15px; border-bottom: 1px solid #eee;">
                            <a href="updateIdeaback.php?id=<?= $p['id'] ?>" class="btn-edit"
                                style="background: rgba(16, 122, 204, 0.1); color: #107acc; padding: 6px 15px; border-radius: 20px; text-decoration: none; font-size: 12px; font-weight: 500;"><i
                                    class="fas fa-edit"></i> Edit</a>
                            <a href="deleteIdeaback.php?id=<?= $p['id'] ?>" class="btn-delete"
                                style="background: rgba(235, 59, 90, 0.1); color: #eb3b5a; padding: 6px 15px; border-radius: 20px; text-decoration: none; font-size: 12px; font-weight: 500;"
                                onclick="confirmDelete(event, this.href)"><i class="fas fa-trash-alt"></i> Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Floating Action Button -->
    <a href="addideaback.php" class="fab" title="Add New Idea"
        style="position: fixed; bottom: 40px; right: 40px; width: 60px; height: 60px; background: #107acc; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; text-decoration: none; box-shadow: 0 5px 20px rgba(16, 122, 204, 0.4); transition: all 0.3s; z-index: 1001;">+</a>

    <!-- Custom Delete Confirmation Modal -->
    <div id="deleteModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center; backdrop-filter: blur(5px);">
        <div
            style="background:white; padding:30px; border-radius:15px; width:400px; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.2); animation: popIn 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);">
            <div
                style="width:70px; height:70px; background:#fff1f0; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                <i class="fas fa-trash-alt" style="font-size:30px; color:#ff4d4f;"></i>
            </div>
            <h3 style="margin-bottom:10px; color:#2d3436; font-size: 1.5rem;">Delete Idea?</h3>
            <p style="color:#636e72; margin-bottom:25px; line-height: 1.5;">
                Are you sure you want to delete this idea?<br>
                <span style="font-size:0.9em; color:#ff4d4f;">This action cannot be undone.</span>
            </p>
            <div style="display:flex; justify-content:center; gap:15px;">
                <button onclick="closeDeleteModal()"
                    style="background:#f1f2f6; border:none; padding:12px 24px; border-radius:10px; cursor:pointer; font-weight:600; color:#57606f; transition:all 0.2s;">
                    Cancel
                </button>
                <a id="confirmDeleteBtn" href="#"
                    style="background:#ff4d4f; color:white; padding:12px 24px; border-radius:10px; text-decoration:none; font-weight:600; display:inline-block; transition:all 0.2s; box-shadow: 0 4px 15px rgba(255, 77, 79, 0.3);">
                    Yes, delete
                </a>
            </div>
        </div>
    </div>

    <style>
        @keyframes popIn {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>

    <script>
        function confirmDelete(e, url) {
            e.preventDefault();
            document.getElementById('confirmDeleteBtn').href = url;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>

    <!-- FOOTER and closing scripts -->
    <?php include 'adminFooter.php'; ?>

    <!-- Chart Script -->
    <script>
        // Search Functionality
        document.getElementById('searchInput')?.addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#recentIdeasTable tbody tr');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        // Also hook into global admin search input if it exists
        document.getElementById('admin-search-input')?.addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#recentIdeasTable tbody tr');

            if (rows.length > 0) {
                rows.forEach(row => {
                    let text = row.innerText.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            }
        });

        const categoryLabels = [
            <?php foreach ($categoryStats as $row) {
                echo '"' . $row['category'] . '",';
            } ?>
        ];
        const categoryCounts = [
            <?php foreach ($categoryStats as $row) {
                echo $row['total'] . ',';
            } ?>
        ];

        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: "Ideas",
                    data: categoryCounts,
                    backgroundColor: [
                        '#107acc', '#8854d0', '#20bf6b', '#fa8231', '#eb3b5a'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12
                        }
                    }
                },
                layout: {
                    padding: 10
                }
            }
        });
    </script>
</body>

</html>