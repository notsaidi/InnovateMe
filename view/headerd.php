<!-- header.php -->
<?php
// header.php
if (!defined('APP_URL')) {
    require_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovateMe - Offres d'Emploi</title>
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/view/templatemo-graph-page.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?= APP_URL ?>/view/assets/css/custom-theme.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* Minimal inline overrides if necessary, or keep empty */
    </style>
</head>

<body>
    <!-- Navigation -->
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $isLoggedIn = isset($_SESSION['user_id']);
    ?>
    <nav id="navbar">
        <div class="nav-container">
            <a href="<?= APP_URL ?>/view/indexback.php" class="logo">
                <div class="logo-icon">
                    <img src="<?= APP_URL ?>/view/logo.png" style="height:50px; border-radius:10px;">
                </div>
                <span class="logo-text">InnovateMe</span>
            </a>

            <ul class="nav-links">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                <li><a href="<?= APP_URL ?>/view/ideas_feed.php"
                        class="<?= ($current_page == 'ideas_feed.php') ? 'active' : '' ?>">Ideas Feed</a></li>
                <li><a href="<?= APP_URL ?>/view/indexd.php"
                        class="<?= ($current_page == 'indexd.php' || $current_page == 'readEvents.php') ? 'active' : '' ?>">Events</a>
                </li>
                <li><a href="<?= APP_URL ?>/controller/OffreController.php?action=index"
                        class="<?= (strpos($_SERVER['PHP_SELF'], 'OffreController') !== false || strpos($_SERVER['PHP_SELF'], 'Offres') !== false) ? 'active' : '' ?>">Offres</a>
                </li>
                <?php if ($isLoggedIn): ?>
                    <li><a href="<?= APP_URL ?>/view/dashboard.php"
                            class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">Profile</a></li>
                    <li><a href="<?= APP_URL ?>/view/index.php"
                            class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">My Ideas</a></li>
                <?php else: ?>
                    <li><a href="<?= APP_URL ?>/view/indexe.php"
                            style="background:linear-gradient(135deg, #06b6d4, #3b82f6); color:white; padding:8px 20px; border-radius:30px;">Login</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <ul class="nav-links-mobile" id="navLinksMobile">
            <li><a href="<?= APP_URL ?>/view/ideas_feed.php">Ideas Feed</a></li>
            <li><a href="<?= APP_URL ?>/view/indexd.php">Events</a></li>
            <li><a href="<?= APP_URL ?>/controller/OffreController.php?action=index">Offres</a></li>
            <?php if ($isLoggedIn): ?>
                <li><a href="<?= APP_URL ?>/view/dashboard.php">Profile</a></li>
                <li><a href="<?= APP_URL ?>/view/index.php">My Ideas</a></li>
            <?php else: ?>
                <li><a href="<?= APP_URL ?>/view/indexe.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Global Toast Notification (Top Left) -->
    <div id="globalToast" style="position:fixed; top:100px; left:20px; background:#111827;
         border:1px solid #1e293b; padding:14px 20px; border-radius:12px;
         color:#e2e8f0; display:none; opacity:0; transform:translateX(-20px);
         transition:all 0.35s ease; z-index:999999; font-size:15px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
    </div>

    <script>
        function showGlobalToast(text, duration = 3000) {
            const toast = document.getElementById('globalToast');
            toast.textContent = text;
            toast.style.display = 'block';
            
            // Trigger reflow
            void toast.offsetWidth;
            
            toast.style.opacity = "1";
            toast.style.transform = "translateX(0)";
            
            setTimeout(() => {
                toast.style.opacity = "0";
                toast.style.transform = "translateX(-20px)";
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 350);
            }, duration);
        }
    </script>