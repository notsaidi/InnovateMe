<?php
// Ensure we have access to common constants if not already defined
if (!defined('APP_URL')) {
    include_once dirname(__DIR__, 2) . '/config.php';
}

// Include Header
include dirname(__DIR__, 2) . '/view/templates/headerFront.php';
?>

<div class="dashboard-section" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
    <div class="dashboard-container"
        style="text-align: center; max-width: 600px; padding: 40px; background: rgba(255, 255, 255, 0.05); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">

        <div style="font-size: 5em; margin-bottom: 20px; animation: bounce 2s infinite;">🎉</div>

        <h2 style="color: #00ffcc; font-size: 2.5em; margin-bottom: 20px; font-weight: 700;">Félicitations !</h2>

        <div
            style="background: rgba(0, 255, 204, 0.1); border: 1px solid rgba(0, 255, 204, 0.3); padding: 20px; border-radius: 10px; margin-bottom: 40px;">
            <p style="color: #ffffff; font-size: 1.2em; line-height: 1.6; margin: 0;">
                <?php
                // Display the message passed from the controller, or a default one
                echo isset($message) ? htmlspecialchars($message) : "Votre candidature a été envoyée avec succès !";
                ?>
            </p>
        </div>

        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="<?= APP_URL ?>/index.php" class="btn-primary"
                style="text-decoration: none; padding: 15px 30px; border-radius: 30px; background: linear-gradient(90deg, #00ffcc, #00c4cc); color: #000; font-weight: bold; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0, 255, 204, 0.3);">
                Retour à l'accueil
            </a>

            <a href="<?= APP_URL ?>/controller/OffreController.php?action=index" class="btn-secondary"
                style="text-decoration: none; padding: 15px 30px; border-radius: 30px; background: rgba(255, 255, 255, 0.1); color: #fff; font-weight: bold; transition: all 0.3s; border: 1px solid rgba(255, 255, 255, 0.2);">
                Voir d'autres offres
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-20px);
        }

        60% {
            transform: translateY(-10px);
        }
    }
</style>

<?php
// Include Footer
include dirname(__DIR__, 2) . '/view/templates/footerFront.php';
?>