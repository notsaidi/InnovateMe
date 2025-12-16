<?php
include '../View/templates/headerFront.php';
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div style="max-width: 700px; margin: 0 auto;">
            <h2 class="section-title">Ajouter une offre</h2>
            <p style="color: #666; margin-bottom: 40px; text-align: center;">Remplissez le formulaire pour créer une
                nouvelle offre d'emploi</p>

            <?php if (!empty($erreurs)): ?>
                <div class="error-message"
                    style="background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; border-radius: 10px; padding: 15px; margin-bottom: 30px;">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p style="color: #ff6b6b; margin: 5px 0;">❌ <?= htmlspecialchars($erreur) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <style>
                @keyframes shine {
                    0% {
                        background-position: 0% 50%;
                        opacity: 0.8;
                    }

                    50% {
                        background-position: 100% 50%;
                        opacity: 1;
                        box-shadow: 0 0 25px rgba(0, 255, 204, 0.8);
                    }

                    100% {
                        background-position: 0% 50%;
                        opacity: 0.8;
                    }
                }

                .glow-card {
                    position: relative;
                    background: rgba(255, 255, 255, 0.02);
                    border-radius: 15px;
                    padding: 30px;
                }

                .glow-card::before {
                    content: "";
                    position: absolute;
                    top: -2px;
                    left: -2px;
                    right: -2px;
                    bottom: -2px;
                    background: linear-gradient(90deg, #00ffcc, #0073e6, #00ffcc);
                    background-size: 200% auto;
                    border-radius: 15px;
                    animation: shine 3s linear infinite;
                    z-index: -1;
                }

                .glow-card::after {
                    content: "";
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(10, 14, 39, 0.98);
                    border-radius: 13px;
                    z-index: -1;
                }
            </style>

            <div class="glow-card">
                <form method="POST" action="OffreController.php?action=ajouter"
                    style="display: flex; flex-direction: column; gap: 25px;">

                    <div class="form-group">
                        <label for="titre"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📝 Titre de l'offre (minimum 5 caractères)
                        </label>
                        <input type="text" id="titre" name="titre"
                            value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>"
                            placeholder="Ex: Développeur Web Senior"
                            style="width: 100%; padding: 15px 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: #ffffff; font-size: 16px; transition: all 0.3s ease;">
                    </div>

                    <div class="form-group">
                        <label for="description"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📄 Description de l'offre
                        </label>
                        <textarea id="description" name="description"
                            placeholder="Décrivez les missions, compétences requises, avantages..."
                            style="width: 100%; padding: 15px 20px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; color: #ffffff; font-size: 16px; min-height: 150px; resize: vertical; font-family: inherit;"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="id_entreprise"
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            🏢 Entreprise
                        </label>
                        <select id="id_entreprise" name="id_entreprise"
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="">Sélectionnez une entreprise...</option>
                            <?php if (isset($entreprises) && is_array($entreprises)): ?>
                                <?php foreach ($entreprises as $entreprise): ?>
                                    <option value="<?= $entreprise['id'] ?>"
                                        <?= (($_POST['id_entreprise'] ?? '') == $entreprise['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($entreprise['company_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="" disabled>Aucune entreprise trouvée</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div
                        style="display: flex; gap: 20px; justify-content: center; align-items: center; margin-top: 20px;">
                        <button type="submit"
                            style="background: transparent; border: none; cursor: pointer; color: white; font-weight: bold; font-size: 1.1em; display: flex; align-items: center; gap: 8px;">
                            <span style="color: #38a169;">✅</span> Créer l'offre
                        </button>
                        <a href="OffreController.php?action=index" class="cta-button"
                            style="background: #3a3a3a; color: #a0a0a0; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-size: 0.9em; display: inline-flex; align-items: center;">
                            ← Retour à la liste
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../View/templates/footerFront.php'; ?>