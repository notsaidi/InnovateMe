<?php
include '../View/templates/headerFront.php';

if (!$offre) {
    die("Offre non trouvée.");
}
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div style="max-width: 700px; margin: 0 auto;">
            <h2 class="section-title">Éditer l'offre</h2>
            <p style="color: #666; margin-bottom: 40px; text-align: center;">Modifiez les informations de l'offre
                d'emploi</p>

            <?php if (!empty($erreurs)): ?>
                <div class="error-message"
                    style="background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; border-radius: 10px; padding: 15px; margin-bottom: 30px;">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p style="color: #ff6b6b; margin: 5px 0;">❌ <?= htmlspecialchars($erreur) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="stat-card">
                <form method="POST" action="OffreController.php?action=editer&id=<?= htmlspecialchars($offre->id) ?>"
                    style="display: flex; flex-direction: column; gap: 25px;">

                    <div class="form-group">
                        <label for="titre"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📝 Titre de l'offre (minimum 5 caractères)
                        </label>
                        <input type="text" id="titre" name="titre"
                            value="<?= htmlspecialchars($_POST['titre'] ?? $offre->titre) ?>"
                            placeholder="Ex: Développeur Web Senior" required
                            style="width: 100%; padding: 15px 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: #ffffff; font-size: 16px; transition: all 0.3s ease;">
                    </div>

                    <div class="form-group">
                        <label for="description"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📄 Description de l'offre
                        </label>
                        <textarea id="description" name="description"
                            placeholder="Décrivez les missions, compétences requises, avantages..." required
                            style="width: 100%; padding: 15px 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: #ffffff; font-size: 16px; min-height: 150px; resize: vertical; font-family: inherit;"><?= htmlspecialchars($_POST['description'] ?? $offre->description) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="id_entreprise"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            🏢 Entreprise
                        </label>
                        <select id="id_entreprise" name="id_entreprise" required
                            style="width: 100%; padding: 15px 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: #ffffff; font-size: 16px;">
                            <option value="" style="color: #000000;">Sélectionnez une entreprise</option>
                            <?php if (isset($entreprises) && is_array($entreprises)): ?>
                                <?php foreach ($entreprises as $entreprise): ?>
                                    <option value="<?= $entreprise['id'] ?>" style="color: #000000;"
                                        <?= ($offre->id_entreprise == $entreprise['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($entreprise['company_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>Aucune entreprise trouvée</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                        <button type="submit" class="cta-button"
                            style="background: var(--accent-light); border: none; cursor: pointer;">
                            💾 Modifier l'offre
                        </button>
                        <a href="OffreController.php?action=index" class="cta-button"
                            style="background: #666; text-decoration: none; display: inline-flex; align-items: center;">
                            ← Retour à la liste
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../View/templates/footerFront.php'; ?>