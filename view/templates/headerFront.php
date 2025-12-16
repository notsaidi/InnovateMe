<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovateMe - Gestion des Offres</title>
    <!-- Use correct path to CSS in view folder -->
    <link rel="stylesheet" href="<?= APP_URL ?>/view/templatemo-graph-page.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --accent: #0073e6;
            --accent-light: #00ccff;
            /* Cyan/Blue light */
            --success: #38a169;
            /* Green */
            --warning: #d69e2e;
            /* Yellow/Orange */
            --error: #e53e3e;
            /* Red */
        }

        .btn-retour {
            background: linear-gradient(135deg, #00ffcc, #00ccff) !important;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3) !important;
            color: #0a0e27 !important;
            font-weight: 700 !important;
        }

        .btn-postuler {
            background: linear-gradient(135deg, #00ffcc, #00ccff) !important;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3) !important;
            color: #0a0e27 !important;
            font-weight: 700 !important;
        }

        .btn-candidatures {
            background: linear-gradient(135deg, #00ffcc, #00ccff) !important;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3) !important;
            color: #0a0e27 !important;
            font-weight: 700 !important;
        }

        .btn-modifier {
            background: linear-gradient(135deg, #00ffcc, #00ccff) !important;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3) !important;
            color: #0a0e27 !important;
            font-weight: 700 !important;
        }

        .btn-supprimer {
            background: linear-gradient(135deg, #00ffcc, #00ccff) !important;
            box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3) !important;
            color: #0a0e27 !important;
            font-weight: 700 !important;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="nav-container">
            <a href="<?= APP_URL ?>/view/indexback.php" class="logo">
                <div class="logo-icon">
                    <!-- Check logo path, assuming view/logo.png or assets/logo.png -->
                    <img src="<?= APP_URL ?>/view/logo.png" style="height:50px; border-radius:10px;">
                </div>
                <span class="logo-text">InnovateMe</span>
            </a>
            <ul class="nav-links">
                <li><a href="<?= APP_URL ?>/view/indexback.php">Dashboard</a></li>
                <li><a href="<?= APP_URL ?>/controller/OffreController.php?action=index" class="active">Offres</a></li>
                <!-- SUPPRIMÉ : Candidatures et Postuler de la navigation -->
                <li><a href="<?= APP_URL ?>/view/admin_dashboard.php">Admin</a></li>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <ul class="nav-links-mobile" id="navLinksMobile">
            <li><a href="<?= APP_URL ?>/view/indexback.php">Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/controller/OffreController.php?action=index" class="active">Offres</a></li>
            <li><a href="<?= APP_URL ?>/view/admin_dashboard.php">Admin</a></li>
        </ul>
    </nav>

    <!-- Contenu principal -->
    <div class="main-container">