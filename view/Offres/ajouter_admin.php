<?php
// Ensure ROOT_PATH is defined if accessing directly
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__, 2) . '/public');
}

// Inclure le header qui contient déjà la structure HTML
?>

<style>
    /* Page specific styles - sans doublons */
    footer,
    .footer-content,
    #navbar,
    .nav-container,
    .nav-links,
    .hamburger {
        display: none !important;
    }

    .dashboard-content .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
    }

    .dashboard-content .form-group {
        margin-bottom: 25px;
    }

    .dashboard-content .form-label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: #2d3436;
    }

    .dashboard-content .form-input,
    .dashboard-content .form-textarea,
    .dashboard-content .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        background: #f8f9fa;
    }

    .dashboard-content .form-input:focus,
    .dashboard-content .form-textarea:focus,
    .dashboard-content .form-select:focus {
        outline: none;
        border-color: #107acc;
        background: white;
        box-shadow: 0 0 0 3px rgba(16, 122, 204, 0.1);
    }

    .dashboard-content .form-textarea {
        resize: vertical;
        min-height: 150px;
        line-height: 1.6;
    }

    .dashboard-content .btn-submit {
        background: #107acc;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .dashboard-content .btn-submit:hover {
        background: #0d63a5;
        transform: translateY(-2px);
    }

    .dashboard-content .btn-cancel {
        background: #f1f2f6;
        color: #747d8c;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
    }

    .dashboard-content .btn-cancel:hover {
        background: #dfe4ea;
        color: #2f3542;
    }

    .dashboard-content .error-box {
        background: #fff1f0;
        border: 1px solid #ffa39e;
        color: #f5222d;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .dashboard-content .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 5px;
    }
</style>

<div class="dashboard-content">
    <!-- Page Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
        <div>
            <h2 class="section-title">Nouvelle Offre</h2>
            <p style="color:#888;">Créer une nouvelle opportunité de carrière</p>
        </div>
        <a href="admin.php?section=offres" class="btn-cancel">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="form-container">
        <?php
        // Vérifier si $erreurs existe
        if (isset($erreurs) && !empty($erreurs)): ?>
            <div class="error-box">
                <ul style="margin:0; padding-left:20px;">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="admin.php?action=admin_ajouter">
            <div class="form-group">
                <label for="titre" class="form-label">Titre de l'offre <span style="color:#e53e3e">*</span></label>
                <input type="text" id="titre" name="titre" class="form-input"
                    value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>"
                    placeholder="Ex: Senior Full Stack Developer">
                <small style="color:#a4b0be; display:block; margin-top:5px;">Minimum 5 caractères</small>
            </div>

            <div class="form-group">
                <label for="id_entreprise" class="form-label">Entreprise <span style="color:#e53e3e">*</span></label>
                <select id="id_entreprise" name="id_entreprise" class="form-select">
                    <option value="">Sélectionnez une entreprise...</option>
                    <?php if (isset($entreprises) && is_array($entreprises)): ?>
                        <?php foreach ($entreprises as $entreprise): ?>
                            <option value="<?= $entreprise['id'] ?>" <?= (($_POST['id_entreprise'] ?? '') == $entreprise['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($entreprise['company_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description du poste <span
                        style="color:#e53e3e">*</span></label>
                <textarea id="description" name="description" class="form-textarea"
                    placeholder="Détaillez les responsabilités, les compétences requises..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <div style="border-top:1px solid #eee; padding-top:30px; display:flex; gap:15px;">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Publier l'offre
                </button>
                <a href="admin.php?section=offres" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php
// Inclure le footer - PAS de structure HTML ici
include_once dirname(__DIR__, 2) . '/view/adminFooter.php';
?>