<?php
/**
 * File: ideas_feed.php
 * Purpose: Ideas Feed with Voting, Search, Translation & Ownership Permissions
 * Theme: Modern Dark Navy Blue / Tech Startup Style
 */
session_start();
include '../controller/IdeaC.php';

$current_user_id = $_SESSION['user_id'] ?? null;

// Handle AJAX Upvote
if (isset($_POST['upvote_id'])) {
    $id = $_POST['upvote_id'];
    $user_id = $_SESSION['user_id'] ?? null;

    if ($user_id === null) {
        echo json_encode(['success' => false, 'error' => 'Please log in to vote']);
        exit;
    }

    $ideaC = new IdeaC();
    $result = $ideaC->upvoteIdea($id, $user_id);
    $newCount = $ideaC->getVotes($id);

    if (is_array($result)) {
        echo json_encode([
            'success' => $result['success'],
            'votes' => $newCount,
            'action' => $result['action'] ?? null
        ]);
    } else {
        echo json_encode(['success' => true, 'votes' => $newCount]);
    }
    exit;
}

include 'headerd.php';

// Get Params for Filtering
$category = isset($_GET['category']) ? $_GET['category'] : 'All';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$ideaC = new IdeaC();
$list = $ideaC->getIdeasFiltered($category, $sort);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ideas Feed - InnovateMe</title>
    <!-- Use Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-dark: #020617;
            /* Deep Navy Black */
            --bg-card: #0f172a;
            /* Slate 900 */
            --primary: #06b6d4;
            /* Cyan 500 */
            --primary-glow: rgba(6, 182, 212, 0.4);
            --accent: #3b82f6;
            /* Blue 500 */
            --text-main: #f8fafc;
            /* Slate 50 */
            --text-muted: #94a3b8;
            /* Slate 400 */
            --gradient-title: linear-gradient(135deg, #22d3ee 0%, #3b82f6 100%);
        }

        body {
            margin: 0;
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at 15% 50%, rgba(6, 182, 212, 0.08), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(59, 130, 246, 0.08), transparent 25%);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Fix header overlap */
        .page-wrapper {
            padding-top: 100px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            margin-bottom: 60px;
            padding: 0 20px;
            animation: fadeIn 0.8s ease-out;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0 0 16px 0;
            background: var(--gradient-title);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(6, 182, 212, 0.2);
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Filters Bar */
        .filters-container {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: center;
            align-items: center;
            margin-bottom: 50px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            padding: 16px 32px;
            border-radius: 100px;
            border: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 1000px;
        }

        .filter-group {
            position: relative;
        }

        .custom-select {
            appearance: none;
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: var(--text-main);
            padding: 12px 40px 12px 20px;
            border-radius: 50px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 150px;
        }

        .custom-select:hover,
        .custom-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 12px rgba(6, 182, 212, 0.15);
            outline: none;
        }

        /* Add custom arrow */
        .select-wrapper::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .search-input {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: var(--text-main);
            padding: 12px 20px 12px 45px;
            border-radius: 50px;
            font-size: 0.95rem;
            width: 300px;
            transition: all 0.3s ease;
        }

        .search-wrapper {
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 12px rgba(6, 182, 212, 0.15);
            width: 320px;
            outline: none;
        }

        .apply-btn {
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(6, 182, 212, 0.4);
        }

        /* Ideas Grid */
        .ideas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 30px;
            width: 90%;
            max-width: 1400px;
            margin-bottom: 80px;
        }

        .idea-card {
            background: var(--bg-card);
            border: 1px solid rgba(148, 163, 184, 0.1);
            border-radius: 20px;
            padding: 28px;
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .idea-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .idea-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 40px -10px rgba(0, 0, 0, 0.5);
            border-color: rgba(6, 182, 212, 0.3);
        }

        .idea-card:hover::before {
            opacity: 1;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .category-badge {
            background: rgba(6, 182, 212, 0.1);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(6, 182, 212, 0.2);
        }

        .card-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .translate-select {
            background: transparent;
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: var(--text-muted);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 0.75rem;
            cursor: pointer;
        }

        .idea-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: white;
            line-height: 1.3;
        }

        .idea-desc {
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 0.95rem;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
            padding-top: 20px;
            margin-top: auto;
        }

        .vote-btn {
            background: rgba(30, 41, 59, 1);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: var(--text-muted);
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .vote-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(6, 182, 212, 0.05);
        }

        .vote-btn.voted {
            background: rgba(6, 182, 212, 0.15);
            border-color: var(--primary);
            color: var(--primary);
        }

        .meta-info {
            font-size: 0.85rem;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .owner-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-sm {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .btn-sm:hover {
            opacity: 0.8;
        }

        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 40px;
            right: 40px;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 100;
        }

        .fab:hover {
            transform: scale(1.1) rotate(90deg);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .filters-container {
                flex-direction: column;
                width: 85%;
                border-radius: 20px;
                gap: 12px;
            }

            .search-input {
                width: 100%;
            }

            .custom-select {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <!-- Hero Section -->
        <header class="hero-section">
            <h1 class="hero-title">Welcome to the Ideas Feed</h1>
            <p class="hero-subtitle">Collaborate, innovate, and shape the future. Vote on the best ideas or share your
                own vision with the community.</p>
        </header>

        <!-- Filters Section -->
        <form method="GET" action="ideas_feed.php" class="filters-container">
            <!-- Search using JS for client side filter on current view, or PHP if implemented -->
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Filter current view...">
            </div>

            <div class="filter-group select-wrapper">
                <select name="category" class="custom-select">
                    <option value="All" <?= $category == 'All' ? 'selected' : '' ?>>All Categories</option>
                    <option value="Tech" <?= $category == 'Tech' ? 'selected' : '' ?>>Technology</option>
                    <option value="Business" <?= $category == 'Business' ? 'selected' : '' ?>>Business</option>
                    <option value="Design" <?= $category == 'Design' ? 'selected' : '' ?>>Design</option>
                    <option value="Other" <?= $category == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <div class="filter-group select-wrapper">
                <select name="sort" class="custom-select">
                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="popular" <?= $sort == 'popular' ? 'selected' : '' ?>>Most Popular</option>
                </select>
            </div>

            <button type="submit" class="apply-btn">Apply Filters</button>
        </form>

        <!-- Main Feed -->
        <div class="ideas-grid">
            <?php foreach ($list as $idea):
                $is_owner = ($current_user_id == $idea['user_id']);
                ?>
                <article class="idea-card">
                    <?php if (!empty($idea['img'])): ?>
                        <div class="idea-img-container"
                            style="margin: -28px -28px 20px -28px; height: 180px; overflow: hidden; border-bottom: 1px solid rgba(148, 163, 184, 0.1);">
                            <img src="<?= htmlspecialchars($idea['img']) ?>" alt="Idea Image"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                    <div class="card-header">
                        <span class="category-badge" data-original="<?= htmlspecialchars($idea['category']) ?>">
                            <?= htmlspecialchars($idea['category']) ?>
                        </span>
                        <div class="card-actions">
                            <select class="translate-select" onchange="translateCard(this)">
                                <option value="original">EN</option>
                                <option value="fr">FR</option>
                                <option value="es">ES</option>
                                <option value="ar">AR</option>
                            </select>
                        </div>
                    </div>

                    <h3 class="idea-title"><?= htmlspecialchars($idea['title']) ?></h3>

                    <div class="idea-desc" data-original="<?= htmlspecialchars($idea['description']) ?>">
                        <?= htmlspecialchars($idea['description']) ?>
                    </div>

                    <div class="card-footer">
                        <button class="vote-btn" data-id="<?= $idea['id'] ?>">
                            <i class="fas fa-thumbs-up"></i>
                            <span class="vote-count"><?= $idea['votes'] ?></span>
                        </button>

                        <div class="meta-info">
                            <span><?= date('M d, Y', strtotime($idea['created_at'])) ?></span>
                        </div>
                    </div>

                    <?php if ($is_owner): ?>
                        <div class="owner-actions">
                            <a href="updateIdea.php?id=<?= $idea['id'] ?>" class="btn-sm btn-edit">Edit</a>
                            <a href="deleteIdea.php?id=<?= $idea['id'] ?>" class="btn-sm btn-delete">Delete</a>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="addidea.php" class="fab" id="addIdeaBtn" title="Add New Idea">+</a>

    <!-- JavaScript -->
    <script>
        const isLoggedIn = <?= $current_user_id ? 'true' : 'false' ?>;

        document.getElementById('addIdeaBtn').addEventListener('click', function (e) {
            if (!isLoggedIn) {
                e.preventDefault();
                // Access showGlobalToast from headerd.php (parent)
                if (typeof showGlobalToast === 'function') {
                    showGlobalToast("Please log in to add an idea. 🔒");
                } else {
                    alert("Please log in to add an idea.");
                }
                setTimeout(() => window.location.href = "indexe.php", 1500);
            }
        });

        // Client-side Search Logic
        const searchInput = document.getElementById('searchInput');
        const ideaCards = document.querySelectorAll('.idea-card');

        searchInput.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase();
            ideaCards.forEach(card => {
                const title = card.querySelector('.idea-title').innerText.toLowerCase();
                const desc = card.querySelector('.idea-desc').innerText.toLowerCase();
                if (title.includes(term) || desc.includes(term)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Upvote Logic
        document.querySelectorAll('.vote-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const ideaId = this.dataset.id;
                const countSpan = this.querySelector('.vote-count');

                fetch('ideas_feed.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'upvote_id=' + ideaId
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            countSpan.textContent = data.votes;
                            if (data.action === 'added') this.classList.add('voted');
                            else if (data.action === 'removed') this.classList.remove('voted');
                        } else if (data.error) {
                            showGlobalToast(data.error);
                        }
                    });
            });
        });

        // Translation Logic
        const categoryDictionary = {
            'Tech': { 'ar': 'تكنولوجيا', 'fr': 'Technologie', 'es': 'Tecnología' },
            'Business': { 'ar': 'أعمال', 'fr': 'Affaires', 'es': 'Negocios' },
            'Design': { 'ar': 'تصميم', 'fr': 'Design', 'es': 'Diseño' },
            'Other': { 'ar': 'أخرى', 'fr': 'Autre', 'es': 'Otro' }
        };

        async function translateCard(select) {
            const lang = select.value;
            const card = select.closest('.idea-card');
            const descEl = card.querySelector('.idea-desc');
            const catEl = card.querySelector('.category-badge');

            const originalDesc = descEl.dataset.original;
            const originalCat = catEl.dataset.original;

            if (lang === 'original') {
                descEl.textContent = originalDesc;
                catEl.textContent = originalCat;
                return;
            }

            // Translate Category
            if (categoryDictionary[originalCat] && categoryDictionary[originalCat][lang]) {
                catEl.textContent = categoryDictionary[originalCat][lang];
            }

            // Translate Description
            descEl.textContent = 'Translating...';
            try {
                const res = await fetch(`https://api.mymemory.translated.net/get?q=${encodeURIComponent(originalDesc)}&langpair=en|${lang}`);
                const data = await res.json();
                if (data.responseData) {
                    descEl.textContent = data.responseData.translatedText;
                } else {
                    descEl.textContent = originalDesc; // Fallback
                }
            } catch (e) {
                console.error(e);
                descEl.textContent = originalDesc;
            }
        }
    </script>
</body>

</html>