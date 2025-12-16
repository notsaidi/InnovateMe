<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Clean Admin Theme -->
    <link rel="stylesheet" href="<?= APP_URL ?>/view/admin-clean.css?v=<?= time(); ?>">

    <style>
        /* Small override to Ensure dark bg not applied by default user agent interactions before css load */
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="#" class="logo">
            <div class="stat-icon" style="font-size:30px;">💡</div>
            <span class="logo-text">InnovateMe</span>
        </a>

        <ul class="menu-links">
            <?php $curPage = basename($_SERVER['PHP_SELF']); ?>
            <?php $action = $_GET['action'] ?? ''; ?>

            <li><a href="<?= APP_URL ?>/view/indexback.php"><span class="icon">📊</span> <span>Dashboard Home</span></a>
            </li>
            <li><a href="<?= APP_URL ?>/view/indexback.php"
                    class="<?= ($curPage == 'indexback.php') ? 'active' : '' ?>"><span class="icon">💡</span>
                    <span>Manage Ideas</span></a>
            </li>
            <li><a href="<?= APP_URL ?>/view/admin_dashboard.php"
                    class="<?= ($curPage == 'admin_dashboard.php' || $action == 'profile' || $action == 'settings') ? 'active' : '' ?>"><span
                        class="icon">👥</span> <span>Manage
                        Users</span></a></li>
            <li><a href="<?= APP_URL ?>/controller/adminControllerd.php?action=list"
                    class="<?= ($action == 'list' || $action == 'participants' || $action == 'sponsors' || $action == 'comments') ? 'active' : '' ?>"><span
                        class="icon">📅</span> <span>Events</span></a></li>
            <li><a href="<?= APP_URL ?>/public/admin.php" class="<?= ($curPage == 'admin.php') ? 'active' : '' ?>"><span
                        class="icon">💰</span>
                    <span>Offres</span></a></li>
            <li><a href="<?= APP_URL ?>/controller/adminControllerd.php?action=comments"><span class="icon">💬</span>
                    <span>Reclamations</span></a></li>
            <li><a href="<?= APP_URL ?>/controller/AuthController.php?action=logout"><span class="icon">🚪</span>
                    <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT Wrapper (Closed in adminFooter.php) -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="top-bar">
            <h2 id="page-title">Admin Management</h2>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search..." id="admin-search-input">
            </div>
            <div class="user-profile">
                <!-- Using session data if available -->
                <div style="text-align:right; margin-right:10px;">
                    <span style="display:block; font-weight:600; font-size:14px; color:#333;">Admin</span>
                    <span style="display:block; font-size:12px; color:#888;">Admin</span>
                </div>
                <div class="user-img"
                    style="width:45px; height:45px; border-radius:50%; background: #107acc; color: white; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:1.2rem;">
                    A
                </div>
            </div>
        </div>

        <!-- CONTENT AREA (Specific page content goes here) -->
        <div id="content-area" style="padding-top: 20px;">