<!-- View/Candidatures/index.php -->
<?php include '../View/templates/headerFront.php'; ?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <h2 class="section-title">Gestion des Candidatures</h2>

        <?php if (empty($candidatures)): ?>
            <div style="text-align: center; padding: 60px; color: #666;">
                <p>Aucune candidature n'a été trouvée.</p>
            </div>
        <?php else: ?>
            <div class="stats-grid">
                <?php foreach ($candidatures as $candidature): ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">📄</div>
                            <div>
                                <div class="stat-title"><?= htmlspecialchars($candidature->offre_titre) ?></div>
                                <div class="stat-category">Candidat #<?= htmlspecialchars($candidature->id_candidat) ?></div>
                                <div class="stat-description">
                                    CV: <?= htmlspecialchars($candidature->cv_path) ?>
                                </div>
                                <div class="stat-date">
                                    Statut: <span style="color: 
                                    <?= $candidature->statut == 'Acceptée' ? '#38a169' :
                                        ($candidature->statut == 'Refusée' ? '#e53e3e' : '#d69e2e') ?>">
                                        <?= htmlspecialchars($candidature->statut) ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
                            <a href="CandidatureController.php?action=traiter&id=<?= $candidature->id ?>&statut=Acceptée"
                                class="cta-button" style="background: #38a169; font-size: 0.9em;">
                                ✅ Accepter
                            </a>
                            <a href="CandidatureController.php?action=traiter&id=<?= $candidature->id ?>&statut=Refusée"
                                class="cta-button" style="background: #e53e3e; font-size: 0.9em;">
                                ❌ Refuser
                            </a>
                            <a href="CandidatureController.php?action=supprimer&id=<?= $candidature->id ?>" class="cta-button"
                                style="background: #666; font-size: 0.9em;"
                                onclick="return confirm('Supprimer cette candidature ?')">
                                🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../View/templates/footerFront.php'; ?>