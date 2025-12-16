<?php
include '../View/headerd.php';

?>

<div class="dashboard-section">
    <link rel="stylesheet" href="<?= APP_URL ?>/view/templatemo-graph-page.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <div class="dashboard-container">
        <h2 class="section-title">Offres d'Emploi Disponibles</h2>
        <p style="color: #a0a0a0; margin-bottom: 30px; text-align: center;">
            Découvrez toutes nos offres d'emploi et postulez en un clic
        </p>

        <div style="display: flex; justify-content: center; gap: 60px; margin-bottom: 40px; flex-wrap: wrap;">
            <a href="OffreController.php?action=ajouter" class="restricted-link"
                style="color: white; font-weight: bold; text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 8px; transition: opacity 0.3s;">
                ➕ Ajouter une offre
            </a>
            <a href="CandidatureController.php?action=postuler" class="restricted-link"
                style="color: white; font-weight: bold; text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 8px; transition: opacity 0.3s;">
                📄 Postuler sans offre spécifique
            </a>
        </div>

        <?php if (empty($offres)): ?>
            <div style="text-align: center; padding: 80px 20px; color: #a0a0a0;">
                <div style="font-size: 4em; margin-bottom: 20px;">💼</div>
                <h3 style="color: #ffffff; margin-bottom: 15px;">Aucune offre disponible</h3>
                <p style="margin-bottom: 25px; font-size: 1.1em;">
                    Il n'y a actuellement aucune offre d'emploi publiée.
                </p>
                <a href="OffreController.php?action=ajouter" class="restricted-link"
                    style="color: white; font-weight: bold; text-decoration: none; font-size: 1.1em; display: inline-flex; align-items: center; gap: 8px; transition: opacity 0.3s;">
                    ➕ Créer la première offre
                </a>
            </div>
        <?php else: ?>
            <div class="stats-grid">
                <?php foreach ($offres as $offre): ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">💼</div>
                            <div style="flex: 1;">
                                <div class="stat-title" style="font-size: 1.1em; margin-bottom: 8px;">
                                    <?= htmlspecialchars($offre->titre) ?>
                                </div>
                                <div class="stat-category" style="margin-bottom: 10px;">
                                    <span style="background: <?= $offre->id_entreprise == 1 ? '#3182ce' : '#38a169' ?>; 
                                          color: white; padding: 3px 10px; border-radius: 12px; font-size: 0.8em;">
                                        <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                                    </span>
                                </div>
                                <div class="stat-description" style="color: #cbd5e0; line-height: 1.5; margin-bottom: 10px;">
                                    <?= htmlspecialchars(substr($offre->description, 0, 120)) ?>
                                    <?= strlen($offre->description) > 120 ? '...' : '' ?>
                                </div>
                                <div class="stat-date" style="color: #718096; font-size: 0.8em;">
                                    📅 <?= htmlspecialchars($offre->date_publication) ?>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 20px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            <a href="OffreController.php?action=details&id=<?= $offre->id ?>" class="cta-button"
                                style="background: var(--accent-light); font-size: 0.85em; padding: 8px 12px;">
                                👁️ Voir Détails
                            </a>
                            <a href="CandidatureController.php?action=postuler&id_offre=<?= $offre->id ?>" class="cta-button"
                                style="background: var(--success); font-size: 0.85em; padding: 8px 12px;">
                                🚀 Postuler
                            </a>
                            <a href="OffreController.php?action=editer&id=<?= $offre->id ?>" class="cta-button"
                                style="background: var(--warning); font-size: 0.85em; padding: 8px 12px;">
                                ✏️ Modifier
                            </a>
                            <a href="OffreController.php?action=supprimer&id=<?= $offre->id ?>" class="cta-button"
                                style="background: var(--error); font-size: 0.85em; padding: 8px 12px;"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer l\\'offre \"
                                <?= addslashes($offre->titre) ?>\" ?')">
                                🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Statistiques en bas de page -->
            <div
                style="text-align: center; margin-top: 40px; padding: 20px; background: rgba(255, 255, 255, 0.03); border-radius: 10px;">
                <p style="color: #a0a0a0; font-size: 0.9em;">
                    📊 <?= count($offres) ?> offre(s) disponible(s) •
                    ⏱️ Postulation en 2 minutes •
                    📧 Réponse rapide
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    const isUserLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    document.querySelectorAll('.restricted-link').forEach(link => {
        link.addEventListener('click', function (e) {
            if (!isUserLoggedIn) {
                e.preventDefault();
                if (typeof showGlobalToast === 'function') {
                    showGlobalToast("Please log in to manage offers or apply. 💼");
                } else {
                    alert("Please log in to manage offers or apply.");
                }
                setTimeout(() => window.location.href = "../view/indexe.php", 1500);
            }
        });
    });
</script>
<?php include '../View/templates/footerFront.php'; ?>