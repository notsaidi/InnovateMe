<?php
/**
 * File: deleteIdeaback.php
 * Purpose: Admin Side - Delete Idea Confirmation
 */
include '../controller/IdeaC.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $pc = new IdeaC();
    $pc->deleteIdea($id);

    $messageTitle = "Idea Deleted";
    $messageText = "The idea has been successfully deleted.";
    $button = "<a href='indexback.php' class='cta-button return-btn'>Return to Dashboard</a>";
} else {
    // No ID provided
    $messageTitle = "No Idea Selected";
    $messageText = "No idea ID was provided.";
    $button = "<a href='indexback.php' class='cta-button return-btn'>Return to Dashboard</a>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Idea - InnovateMe Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #107acc;
            --primary-light: #4da6ff;
            --dark: #333;
            --light: #f4f7f6;
            --sidebar-bg: #ffffff;
            --text-color: #333;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--light);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar & Layout */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: var(--text-color);
            position: fixed;
            height: 100%;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .menu-links {
            list-style: none;
            flex-grow: 1;
        }

        .menu-links li {
            margin-bottom: 10px;
        }

        .menu-links a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #666;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .menu-links a:hover,
        .menu-links a.active {
            background: rgba(16, 122, 204, 0.1);
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }

        .menu-links .icon {
            margin-right: 15px;
            font-size: 18px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 20px 40px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding: 15px 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Confirmation Card */
        .confirmation-container {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 500px;
            margin: 50px auto;
        }

        .confirmation-container h2 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .confirmation-container p {
            color: #666;
            margin-bottom: 30px;
        }

        .button-group a {
            display: inline-block;
            margin: 0 10px;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            color: white;
            transition: all 0.2s ease;
        }

        .delete-btn {
            background: #eb3b5a;
        }

        .delete-btn:hover {
            background: #d6304c;
        }

        .cancel-btn,
        .return-btn {
            background: #888;
        }

        .cancel-btn:hover,
        .return-btn:hover {
            background: #666;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="indexback.php" class="logo">
            <div class="stat-icon" style="font-size:30px;">💡</div>
            <span class="logo-text">InnovateMe</span>
        </a>

        <ul class="menu-links">
            <li><a href="indexback.php"><span class="icon">📊</span> <span>Dashboard Home</span></a></li>
            <li><a href="indexback.php" class="active"><span class="icon">💡</span> <span>Manage Ideas</span></a></li>
            <li><a href="users.php"><span class="icon">👥</span> <span>Manage Users</span></a></li>
            <li><a href="events.php"><span class="icon">📅</span> <span>Events</span></a></li>
            <li><a href="offre.php"><span class="icon">💰</span> <span>Offers</span></a></li>
            <li><a href="reclamations.php"><span class="icon">⚠️</span> <span>Reclamation</span></a></li>
            <li style="margin-top: auto;"><a href="settings.php"><span class="icon">⚙️</span> <span>Settings</span></a>
            </li>
            <li><a href="logOut.php"><span class="icon">🚪</span> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
            <h2>Delete Idea</h2>
            <div class="user-profile">
                <div style="text-align: right;">
                    <strong>Admin User</strong><br>
                    <small>admin@innovateme.com</small>
                </div>
                <div class="user-img">A</div>
            </div>
        </div>

        <div class="confirmation-container">
            <h2><?= $messageTitle ?></h2>
            <p><?= $messageText ?></p>
            <div class="button-group"><?= $button ?></div>
        </div>
    </div>
</body>

</html>