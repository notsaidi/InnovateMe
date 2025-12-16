<?php
include '../View/templates/headerFront.php';

if (!$offre) {
    die("Offre non trouvée.");
}
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div style="max-width: 800px; margin: 0 auto;">

            <!-- En-tête de l'offre -->
            <div
                style="background: rgba(255, 255, 255, 0.03); border-radius: 15px; padding: 30px; margin-bottom: 30px; border: 1px solid rgba(255, 255, 255, 0.1);">
                <div
                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 20px;">
                    <div style="flex: 1;">
                        <h1 class="section-title" style="margin-bottom: 10px; text-align: left; font-size: 2em;">
                            <?= htmlspecialchars($offre->titre) ?></h1>
                        <div
                            style="display: flex; gap: 15px; align-items: center; margin-bottom: 15px; flex-wrap: wrap;">
                            <span
                                style="background: <?= $offre->id_entreprise == 1 ? '#3182ce' : '#38a169' ?>; 
                                  color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.9em; font-weight: 600;">
                                🏢 <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                            </span>
                            <span style="color: #a0a0a0; font-size: 0.9em;">
                                📅 Publiée le <?= htmlspecialchars($offre->date_publication) ?>
                            </span>
                        </div>
                    </div>

                    <!-- BOUTON POSTULER PRINCIPAL -->
                    <a href="CandidatureController.php?action=postuler&id_offre=<?= $offre->id ?>" class="cta-button"
                        style="background: linear-gradient(135deg, #00ffcc, #00ccff); 
                              font-size: 1.1em; 
                              padding: 15px 30px; 
                              white-space: nowrap;
                              text-decoration: none;
                              display: inline-flex;
                              align-items: center;
                              gap: 8px;">
                        🚀 Postuler
                    </a>
                </div>

                <!-- Description détaillée -->
                <div style="background: rgba(0, 0, 0, 0.2); padding: 20px; border-radius: 10px; margin-top: 20px;">
                    <h3 style="color: #00ffcc; margin-bottom: 15px; font-size: 1.3em;">📋 Description du poste</h3>
                    <p style="color: #e2e8f0; line-height: 1.7; font-size: 1.1em; white-space: pre-line;">
                        <?= htmlspecialchars($offre->description) ?>
                    </p>
                </div>

                <!-- Informations supplémentaires -->
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 25px;">
                    <div
                        style="background: rgba(0, 255, 204, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 0.9em; color: #00ffcc; margin-bottom: 5px;">📁 Type</div>
                        <div style="font-weight: 600; color: white;">CDI</div>
                    </div>
                    <div
                        style="background: rgba(0, 204, 255, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 0.9em; color: #00ccff; margin-bottom: 5px;">📍 Localisation</div>
                        <div style="font-weight: 600; color: white;">Casablanca</div>
                    </div>
                    <div
                        style="background: rgba(255, 107, 107, 0.1); padding: 15px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 0.9em; color: #ff6b6b; margin-bottom: 5px;">💰 Salaire</div>
                        <div style="font-weight: 600; color: white;">Compétitif</div>
                    </div>
                </div>
            </div>

            <!-- Section d'actions -->
            <div style="background: rgba(255, 255, 255, 0.02); border-radius: 15px; padding: 25px; text-align: center;">
                <h3 style="color: #00ffcc; margin-bottom: 20px; font-size: 1.2em;">Actions disponibles</h3>

                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="OffreController.php?action=index" class="btn-retour"
                        style="display: inline-block; padding: 15px 40px; color: white; text-decoration: none; border-radius: 30px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;">
                        ← Retour aux offres
                    </a>
                    <a href="CandidatureController.php?action=postuler&id_offre=<?= $offre->id ?>" class="btn-postuler"
                        style="display: inline-block; padding: 15px 40px; color: white; text-decoration: none; border-radius: 30px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;">
                        📄 Postuler maintenant
                    </a>

                    <!-- NOUVEAU BOUTON : Voir les candidatures -->
                    <a href="OffreController.php?action=candidatures&id=<?= $offre->id ?>" class="btn-candidatures"
                        style="display: inline-block; padding: 15px 40px; color: white; text-decoration: none; border-radius: 30px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;">
                        👥 Voir les candidatures
                    </a>

                    <a href="OffreController.php?action=editer&id=<?= $offre->id ?>" class="btn-modifier"
                        style="display: inline-block; padding: 15px 40px; color: white; text-decoration: none; border-radius: 30px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;">
                        ✏️ Modifier l'offre
                    </a>
                    <a href="OffreController.php?action=supprimer&id=<?= $offre->id ?>" class="btn-supprimer"
                        style="display: inline-block; padding: 15px 40px; color: white; text-decoration: none; border-radius: 30px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;"
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer l\\'offre \"
                        <?= addslashes($offre->titre) ?>\" ?')">
                        🗑️ Supprimer l'offre
                    </a>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div style="margin-top: 30px; text-align: center;">
                <p style="color: #718096; font-size: 0.9em;">
                    ⚡ Postulation rapide • 📧 Réponse sous 48h • 🔒 Données sécurisées
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../View/templates/footerFront.php'; ?>