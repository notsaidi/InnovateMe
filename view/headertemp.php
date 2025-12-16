<!-- header.php -->
<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graph Page - Modern Analytics Dashboard</title>
    <link rel="stylesheet" href="templatemo-graph-page.css">

    <style>
        /* Logo container */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: -210px; /* move left, adjust as needed */
        }

        /* Logo image */
        .logo-img {
            width: 60px;
            height: auto;
            border-radius: 10px;
            object-fit: contain;
        }

        /* Text next to logo */
        .logo-text {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
<!-- Navigation -->
<nav id="navbar">
    <div class="nav-container">
        <!-- Logo now links to index.php -->
        <a href="../view/index.php" class="logo">
            <img src="logo.png" alt="Logo" class="logo-img">
            <span class="logo-text">INNOVATE_ME</span>
        </a>

        <ul class="nav-links">
            <li><a href="../view/index.php" class="active">Home</a></li>
        </ul>

        <a href="https://www.google.com/search" target="_blank" rel="noopener" title="Search">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
        </a>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <ul class="nav-links-mobile" id="navLinksMobile">
        <li><a href="../view/index.php" class="active">Home</a></li>
    </ul>
</nav>
