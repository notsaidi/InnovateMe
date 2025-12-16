<?php
/**
 * File: index.php
 * Purpose: User Side - My Ideas Draft Page
 */
session_start();
include '../controller/IdeaC.php';

$current_user_id = $_SESSION['user_id'] ?? null;
?>
<?php include 'headerd.php'; ?>
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<style>
    /* Mobile Toggle */
    .mobile-toggle {
        position: fixed;
        top: 25px;
        right: 25px;
        z-index: 2001;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 20px;
        width: 30px;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .mobile-toggle span {
        display: block;
        height: 3px;
        width: 100%;
        background-color: #00ffcc;
        border-radius: 3px;
        transition: all 0.3s ease;
    }

    /* Top Nav Links - Enhanced & Always Visible */
    .top-nav-links {
        position: fixed;
        /* Always visible */
        top: 25px;
        right: 50px;
        display: flex;
        gap: 0;
        /* Gap handled by padding */
        z-index: 1000;
        background: rgba(18, 21, 40, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 5px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .top-nav-links:hover {
        background: rgba(18, 21, 40, 0.85);
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    .top-nav-links a {
        color: #cbd5e0;
        text-decoration: none;
        font-size: 16px;
        /* Reverted size */
        font-weight: 500;
        /* Reverted weight */
        padding: 10px 24px;
        border-radius: 40px;
        transition: all 0.3s ease;
        /* Removed uppercase and letter-spacing */
    }

    .top-nav-links a:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.05);
        text-shadow: 0 0 10px rgba(0, 255, 204, 0.5);
    }


    /* Don't push content - let sidebar overlay on mobile */
    body {
        margin-left: 0;
        transition: margin-left 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
</style>

<script>
    // Sidebar toggle functionality
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle && sidebar && sidebarOverlay) {
            sidebarToggle.addEventListener('click', function () {
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            sidebarOverlay.addEventListener('click', function () {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });

            // Close sidebar when clicking a link
            const sidebarLinks = sidebar.querySelectorAll('a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                    }
                });
            });
        }
    });
</script>




<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-text">
            <h1>My Ideas Draft</h1>
            <h3>Manage and edit your posted ideas</h3>
        </div>
    </div>
    <div class="hero-bg"></div>
    <div class="geometric-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
        <div class="shape shape5"></div>
        <div class="shape shape6"></div>
    </div>
</section>

<!-- My Ideas Section -->
<section class="reports-section" id="my-ideas">
    <style>
        .blue-btn {
            background-color: #4da6ff;
            color: white;
            padding: 17px 24px;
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

        .stat-description {
            max-height: 80px;
            overflow: hidden;
            color: white;
            font-size: 16px;
            transition: max-height 0.3s ease;
            white-space: normal;
            overflow-wrap: break-word;
        }

        .view-more-btn {
            margin-top: 5px;
            font-size: 12px;
            background: none;
            border: none;
            color: #00aaff;
            cursor: pointer;
            padding: 0;
        }
    </style>

    <div class="dashboard-container">
        <h2 class="section-title">My Ideas</h2>
        <div style="text-align:center; margin-bottom: 20px;">
            <input type="text" id="searchInput" placeholder="Search my ideas by title..."
                style="padding: 10px 15px; width: 50%; border-radius: 10px; border: 1px solid #ccc;">
        </div>

        <div class="stats-grid">
            <?php
            $ideaC = new IdeaC();
            $result = $ideaC->listIdea();
            $all_ideas = $result->fetchAll(PDO::FETCH_ASSOC);

            // Filter to show only current user's ideas
            $my_ideas = array_filter($all_ideas, function ($idea) use ($current_user_id) {
                return $idea['user_id'] == $current_user_id;
            });

            if (empty($my_ideas)) {
                echo '<p style="color: #94a3b8; text-align: center; grid-column: 1/-1;">You haven\'t posted any ideas yet. <a href="addidea.php" style="color: #00ffcc;">Create your first idea!</a></p>';
            }

            foreach ($my_ideas as $p) {
                ?>
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">💡</div>
                        <div>
                            <!-- Vote count (read-only on draft page) -->
                            <div
                                style="margin-bottom: 10px; padding: 8px 16px; background: rgba(0, 255, 204, 0.1); border: 1px solid rgba(0, 255, 204, 0.3); border-radius: 8px; display: inline-block;">
                                👍 <span><?= $p['votes'] ?></span> votes
                            </div>

                            <!-- Title -->
                            <div style="margin-bottom: 5px; color: #a0a0a0; font-size: 0.9em;">Title:</div>
                            <div class="stat-title"><?= htmlspecialchars($p['title']) ?></div>

                            <!-- Category -->
                            <div style="margin-bottom: 5px; color: #a0a0a0; font-size: 0.9em;">Category:</div>
                            <div class="stat-category">
                                <?= htmlspecialchars($p['category']) ?>
                            </div>

                            <!-- Description -->
                            <div style="margin-bottom: 5px; color: #a0a0a0; font-size: 0.9em;">Description:</div>
                            <div class="stat-description">
                                <?= htmlspecialchars($p['description']) ?>
                            </div>

                            <!-- Date -->
                            <div class="stat-date"><?= htmlspecialchars($p['created_at']) ?></div>

                            <!-- View More button -->
                            <button class="view-more-btn">View More</button>
                        </div>
                    </div>

                    <!-- Update & Delete buttons -->
                    <div style="margin-top: 15px;">
                        <a href="updateIdea.php?id=<?= $p['id'] ?>" class="blue-btn"><i class="fas fa-edit"></i>
                            Update</a>
                        <a href="deleteIdea.php?id=<?= $p['id'] ?>" class="blue-btn"><i class="fas fa-trash-alt"></i>
                            Delete</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const statCards = document.querySelectorAll('.stat-card');

        searchInput.addEventListener('keyup', function () {
            const filter = searchInput.value.toLowerCase();
            statCards.forEach(card => {
                const title = card.querySelector('.stat-title').textContent.toLowerCase();
                card.style.display = title.includes(filter) ? '' : 'none';
            });
        });

        // View More toggle
        document.querySelectorAll('.view-more-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const statCard = btn.closest('.stat-card');
                const desc = statCard.querySelector('.stat-description');

                if (desc.classList.contains('expanded')) {
                    desc.classList.remove('expanded');
                    desc.style.maxHeight = '80px';
                    btn.textContent = 'View More';
                } else {
                    desc.classList.add('expanded');
                    desc.style.maxHeight = 'none';
                    btn.textContent = 'View Less';
                }
            });
        });
    </script>
</section>





<!-- Contact Section -->
<section class="contact-section" id="contact">
    <div class="contact-grid" style="justify-content: center;">
        <div class="contact-info">
            <h3>Creators</h3>
            <div class="contact-item">
                <div class="contact-details">
                    <p>Anas Saidi, Eya Dhkil, Mohamed Ali Aniba ,khadija Chrif</p>
                </div>
            </div>

            <h3>Get in Touch</h3>
            <div class="contact-item">
                <div class="contact-details">
                    <h4>Email</h4>
                    <p>InnovateMe@gmail.com</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-details">
                    <h4>Phone</h4>
                    <p>+212 636 490</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const searchInput = document.getElementById('searchInput');
    const statCards = document.querySelectorAll('.stat-card');

    searchInput.addEventListener('keyup', function () {
        const filter = searchInput.value.toLowerCase();

        statCards.forEach(card => {
            const title = card.querySelector('.stat-title').textContent.toLowerCase();
            if (title.includes(filter)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Toast notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            left: 20px;
            top: 20px;
            background: ${type === 'error' ? 'linear-gradient(135deg, #ff6b6b, #ff4757)' : 'linear-gradient(135deg, #00ffcc, #00d4aa)'};
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            font-size: 15px;
            font-weight: 500;
            transform: translateX(-400px);
            transition: transform 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);

        // Slide in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 10);

        // Slide out and remove
        setTimeout(() => {
            notification.style.transform = 'translateX(-400px)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('upvote-btn')) {
            const btn = e.target.closest('.upvote-btn'); // ensure we have the button even if clicking icon/span
            if (!btn) return;

            const ideaId = btn.dataset.id;
            const voteCount = btn.querySelector('.vote-count'); // Correctly select child span

            fetch('index.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'upvote_id=' + encodeURIComponent(ideaId)
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success && voteCount) {
                        voteCount.textContent = data.votes; // updates instantly

                        // Visual feedback for toggle
                        if (data.action === 'added') {
                            btn.style.backgroundColor = 'rgba(0, 255, 204, 0.2)';
                            btn.style.color = '#00ffcc';
                        } else if (data.action === 'removed') {
                            btn.style.backgroundColor = '';
                            btn.style.color = '';
                        }
                    } else if (data.error) {
                        // Show toast notification instead of alert
                        showNotification(data.error, 'error');
                    }
                })
                .catch(err => console.error(err));
        }
    });


    const categoryDictionary = {
        'Tech': {
            'ar': 'تكنولوجيا',
            'fr': 'Technologie',
            'es': 'Tecnología',
            'en': 'Tech'
        },
        'Business': {
            'ar': 'أعمال',
            'fr': 'Affaires',
            'es': 'Negocios',
            'en': 'Business'
        },
        'Design': {
            'ar': 'تصميم',
            'fr': 'Design',
            'es': 'Diseño',
            'en': 'Design'
        },
        'Other': {
            'ar': 'أخرى',
            'fr': 'Autre',
            'es': 'Otro',
            'en': 'Other'
        }
    };

    async function translateCard(selectElement) {
        const lang = selectElement.value;
        const cardBody = selectElement.parentElement;
        const categoryDiv = cardBody.querySelector('.stat-category');
        const descriptionDiv = cardBody.querySelector('.stat-description');

        // 1. Translate Category (Dictionary)
        const originalCategory = categoryDiv.getAttribute('data-original');

        if (lang === 'original') {
            categoryDiv.textContent = originalCategory;
            descriptionDiv.innerText = descriptionDiv.getAttribute('data-original');
        } else {
            // Category Dictionary Lookup
            if (categoryDictionary[originalCategory] && categoryDictionary[originalCategory][lang]) {
                categoryDiv.textContent = categoryDictionary[originalCategory][lang];
            } else {
                // Fallback
                categoryDiv.textContent = originalCategory;
            }

            // 2. Translate Description (API)
            const originalDesc = descriptionDiv.getAttribute('data-original');
            descriptionDiv.textContent = 'Translating...';

            try {
                const response = await fetch(`https://api.mymemory.translated.net/get?q=${encodeURIComponent(originalDesc)}&langpair=en|${lang}`);
                const data = await response.json();

                if (data.responseData && data.responseData.translatedText) {
                    descriptionDiv.textContent = data.responseData.translatedText;
                } else {
                    descriptionDiv.textContent = 'Error translating.';
                }
            } catch (error) {
                console.error('Translation error:', error);
                descriptionDiv.textContent = 'Error translating.';
            }
        }
    }
</script>

<!-- Floating Action Button -->
<a href="addidea.php" class="fab" title="Add New Idea">💡</a>

<?php include 'footer.php'; ?>