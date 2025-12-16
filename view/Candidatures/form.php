<?php
include '../View/templates/headerFront.php';

// Initialiser les variables
$candidature = $candidature ?? new Candidature();
$offre_info = $offre_info ?? null;
$offres = $offres ?? [];
$erreurs = $erreurs ?? [];

// Important: Si on a des erreurs en session, les récupérer
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['form_erreurs'])) {
    $erreurs = $_SESSION['form_erreurs'];
}
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div style="max-width: 600px; margin: 0 auto;">

            <!-- En-tête contextuel -->
            <?php if ($offre_info): ?>
                <div
                    style="background: linear-gradient(135deg, rgba(0, 255, 204, 0.1), rgba(0, 204, 255, 0.1)); 
                        border-radius: 15px; padding: 20px; margin-bottom: 30px; border: 1px solid rgba(0, 255, 204, 0.3);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                        <div style="font-size: 2em;">💼</div>
                        <div>
                            <h3 style="color: #00ffcc; margin: 0; font-size: 1.2em;">Postulation en cours</h3>
                            <p style="color: #a0a0a0; margin: 5px 0 0 0; font-size: 1em;">
                                Vous postulez pour : <strong><?= htmlspecialchars($offre_info->titre) ?></strong>
                            </p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <h2 class="section-title">Postuler à une offre</h2>
                <p style="color: #a0a0a0; margin-bottom: 30px; text-align: center;">
                    Remplissez le formulaire pour postuler à une offre d'emploi
                </p>
            <?php endif; ?>

            <!-- Affichage du message de succès -->
            <?php if (isset($_SESSION['message_success'])): ?>
                <div class="success-message"
                    style="background: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; border-radius: 10px; padding: 15px; margin-bottom: 30px; animation: slideIn 0.5s ease-out;">
                    <p style="color: #28a745; margin: 0; display: flex; align-items: center; gap: 10px; font-weight: 500;">
                        ✅ <?= htmlspecialchars($_SESSION['message_success']) ?>
                    </p>
                </div>
                <?php unset($_SESSION['message_success']); ?>
            <?php endif; ?>

            <!-- Affichage des erreurs globales -->
            <?php if (!empty($erreurs)): ?>
                <div class="error-message"
                    style="background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; border-radius: 10px; padding: 15px; margin-bottom: 30px;">
                    <?php foreach ($erreurs as $champ => $message): ?>
                        <?php if ($champ !== 'email' && $champ !== 'id_offre' && $champ !== 'cv_file'): ?>
                            <p style="color: #ff6b6b; margin: 5px 0; display: flex; align-items: center; gap: 8px;">
                                ❌ <?= htmlspecialchars($message) ?>
                            </p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="stat-card">
                <form method="POST" id="candidatureForm"
                    action="<?= APP_URL ?>/controller/CandidatureController.php?action=postuler<?= $offre_info ? '&id_offre=' . $offre_info->id : '' ?>"
                    enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 25px;">

                    <!-- Champ email - with JS validation only -->
                    <div class="form-group">
                        <label
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📧 Votre email *
                        </label>
                        <input type="text" id="email" name="email"
                            value="<?= htmlspecialchars($candidature->getEmail() ?? '') ?>"
                            placeholder="votre@email.com"
                            style="width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid <?= isset($erreurs['email']) ? '#e53e3e' : 'rgba(255, 255, 255, 0.1)' ?>; border-radius: 8px; color: #ffffff; font-size: 16px;">
                        <div id="emailError" class="error-message"
                            style="color: #e53e3e; font-size: 0.8em; margin-top: 5px; display: none;"></div>
                        <?php if (isset($erreurs['email'])): ?>
                            <small style="color: #e53e3e; font-size: 0.8em; display: block; margin-top: 5px;">
                                ⚠️ <?= htmlspecialchars($erreurs['email']) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- Champ nom - NEW -->
                    <div class="form-group">
                        <label
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            👤 Votre nom *
                        </label>
                        <input type="text" id="nom" name="nom"
                            value="<?= htmlspecialchars($candidature->getNom() ?? '') ?>" placeholder="John Doe"
                            style="width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid <?= isset($erreurs['nom']) ? '#e53e3e' : 'rgba(255, 255, 255, 0.1)' ?>; border-radius: 8px; color: #ffffff; font-size: 16px;">
                        <div id="nomError" class="error-message"
                            style="color: #e53e3e; font-size: 0.8em; margin-top: 5px; display: none;"></div>
                        <?php if (isset($erreurs['nom'])): ?>
                            <small style="color: #e53e3e; font-size: 0.8em; display: block; margin-top: 5px;">
                                ⚠️ <?= htmlspecialchars($erreurs['nom']) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- Champ offre - avec JS validation -->
                    <div class="form-group">
                        <label
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📝 Offre concernée *
                        </label>
                        <?php if ($offre_info): ?>
                            <input type="hidden" name="id_offre" value="<?= htmlspecialchars($offre_info->id) ?>">
                            <div
                                style="background: rgba(0, 255, 204, 0.1); padding: 12px 15px; border-radius: 8px; border: 1px solid rgba(0, 255, 204, 0.3);">
                                <strong style="color: #00ffcc;"><?= htmlspecialchars($offre_info->titre) ?></strong>
                                <div style="color: #a0a0a0; font-size: 0.9em; margin-top: 5px;">
                                    <?= htmlspecialchars($offre_info->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <select name="id_offre" id="id_offre"
                                style="width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid <?= isset($erreurs['id_offre']) ? '#e53e3e' : 'rgba(255, 255, 255, 0.1)' ?>; border-radius: 8px; color: #ffffff; font-size: 16px;">
                                <option value="">Sélectionnez une offre</option>
                                <?php
                                $selectedId = $candidature->getIdOffre();
                                foreach ($offres as $offre): ?>
                                    <option value="<?= $offre->id ?>" <?= ($selectedId == $offre->id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($offre->titre) ?> -
                                        <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="offreError" class="error-message"
                                style="color: #e53e3e; font-size: 0.8em; margin-top: 5px; display: none;"></div>
                            <?php if (isset($erreurs['id_offre'])): ?>
                                <small style="color: #e53e3e; font-size: 0.8em; display: block; margin-top: 5px;">
                                    ⚠️ <?= htmlspecialchars($erreurs['id_offre']) ?>
                                </small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Upload CV - avec JS validation -->
                    <div class="form-group">
                        <label
                            style="display: block; margin-bottom: 8px; font-size: 14px; color: #a0a0a0; font-weight: 500;">
                            📄 Votre CV (PDF ou Word) *
                        </label>
                        <input type="file" name="cv_file" id="cv_file" accept=".pdf,.doc,.docx"
                            style="width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid <?= isset($erreurs['cv_file']) ? '#e53e3e' : 'rgba(255, 255, 255, 0.1)' ?>; border-radius: 8px; color: #ffffff; font-size: 16px;">
                        <div id="cvError" class="error-message"
                            style="color: #e53e3e; font-size: 0.8em; margin-top: 5px; display: none;"></div>
                        <?php if (isset($erreurs['cv_file'])): ?>
                            <small style="color: #e53e3e; font-size: 0.8em; display: block; margin-top: 5px;">
                                ⚠️ <?= htmlspecialchars($erreurs['cv_file']) ?>
                            </small>
                        <?php else: ?>
                            <small style="color: #718096; font-size: 0.8em; display: block; margin-top: 5px;">
                                Formats acceptés : PDF, DOC, DOCX • Taille max : 5MB
                            </small>
                        <?php endif; ?>
                    </div>

                    <!-- BOUTON SOUMETTRE -->
                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
                        <button type="submit" class="cta-button"
                            style="background: var(--accent); border: none; cursor: pointer; padding: 12px 30px;">
                            🚀 Soumettre ma candidature
                        </button>
                        <a href="<?= $offre_info ? 'OffreController.php?action=details&id=' . $offre_info->id : 'OffreController.php?action=index' ?>"
                            class="cta-button"
                            style="background: #666; text-decoration: none; display: inline-flex; align-items: center; padding: 12px 20px;">
                            ← Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Validation -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('candidatureForm');
        const emailInput = document.getElementById('email');
        const nomInput = document.getElementById('nom');
        const offreSelect = document.getElementById('id_offre');
        const cvInput = document.getElementById('cv_file');

        const emailError = document.getElementById('emailError');
        const nomError = document.getElementById('nomError');
        const offreError = document.getElementById('offreError');
        const cvError = document.getElementById('cvError');

        // Validation functions
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function validateNom(nom) {
            return nom.trim() !== "" && nom.trim().length <= 100;
        }

        function validateOffre(offreValue) {
            return offreValue !== "";
        }

        function validateCV(file) {
            if (!file) return false;

            const allowedTypes = ['application/pdf', 'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            const maxSize = 5 * 1024 * 1024; // 5MB

            // Check file type (MIME type OR extension)
            const fileName = file.name.toLowerCase();
            const fileExtension = fileName.split('.').pop();
            const allowedExtensions = ['pdf', 'doc', 'docx'];
            
            const isValidType = allowedTypes.includes(file.type);
            const isValidExtension = allowedExtensions.includes(fileExtension);

            if (!isValidType && !isValidExtension) {
                return { valid: false, message: "Seuls les fichiers PDF, DOC et DOCX sont autorisés." };
            }

            // Check file size
            if (file.size > maxSize) {
                return { valid: false, message: "Le fichier est trop volumineux. Taille maximale: 5MB." };
            }

            return { valid: true };
        }

        // Real-time validation
        emailInput.addEventListener('blur', function () {
            const email = emailInput.value.trim();

            if (email === "") {
                emailError.textContent = "L'email est obligatoire.";
                emailError.style.display = 'block';
                emailInput.style.borderColor = '#e53e3e';
            } else if (!validateEmail(email)) {
                emailError.textContent = "Format d'email invalide (ex: nom@domaine.com).";
                emailError.style.display = 'block';
                emailInput.style.borderColor = '#e53e3e';
            } else {
                emailError.style.display = 'none';
                emailInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            }
        });

        nomInput.addEventListener('blur', function () {
            const nom = nomInput.value.trim();

            if (nom === "") {
                nomError.textContent = "Le nom est obligatoire.";
                nomError.style.display = 'block';
                nomInput.style.borderColor = '#e53e3e';
            } else if (nom.length > 100) {
                nomError.textContent = "Le nom ne doit pas dépasser 100 caractères.";
                nomError.style.display = 'block';
                nomInput.style.borderColor = '#e53e3e';
            } else {
                nomError.style.display = 'none';
                nomInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            }
        });

        if (offreSelect) {
            offreSelect.addEventListener('change', function () {
                if (validateOffre(offreSelect.value)) {
                    offreError.style.display = 'none';
                    offreSelect.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                }
            });
        }

        cvInput.addEventListener('change', function () {
            const file = cvInput.files[0];

            if (!file) {
                cvError.textContent = "Veuillez sélectionner un fichier CV.";
                cvError.style.display = 'block';
                cvInput.style.borderColor = '#e53e3e';
                return;
            }

            const cvValidation = validateCV(file);
            if (!cvValidation.valid) {
                cvError.textContent = cvValidation.message;
                cvError.style.display = 'block';
                cvInput.style.borderColor = '#e53e3e';
            } else {
                cvError.style.display = 'none';
                cvInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            }
        });

        // Form submission validation
        form.addEventListener('submit', function (event) {
            let isValid = true;
            const email = emailInput.value.trim();
            const nom = nomInput.value.trim();

            // Validate email
            if (email === "") {
                emailError.textContent = "L'email est obligatoire.";
                emailError.style.display = 'block';
                emailInput.style.borderColor = '#e53e3e';
                isValid = false;
            } else if (!validateEmail(email)) {
                emailError.textContent = "Format d'email invalide (ex: nom@domaine.com).";
                emailError.style.display = 'block';
                emailInput.style.borderColor = '#e53e3e';
                isValid = false;
            }

            // Validate nom
            if (nom === "") {
                nomError.textContent = "Le nom est obligatoire.";
                nomError.style.display = 'block';
                nomInput.style.borderColor = '#e53e3e';
                isValid = false;
            } else if (nom.length > 100) {
                nomError.textContent = "Le nom ne doit pas dépasser 100 caractères.";
                nomError.style.display = 'block';
                nomInput.style.borderColor = '#e53e3e';
                isValid = false;
            }

            // Validate offre (if not pre-selected)
            if (offreSelect && !validateOffre(offreSelect.value)) {
                offreError.textContent = "Veuillez sélectionner une offre.";
                offreError.style.display = 'block';
                offreSelect.style.borderColor = '#e53e3e';
                isValid = false;
            }

            // Validate CV
            const file = cvInput.files[0];
            if (!file) {
                cvError.textContent = "Veuillez sélectionner un fichier CV.";
                cvError.style.display = 'block';
                cvInput.style.borderColor = '#e53e3e';
                isValid = false;
            } else {
                const cvValidation = validateCV(file);
                if (!cvValidation.valid) {
                    cvError.textContent = cvValidation.message;
                    cvError.style.display = 'block';
                    cvInput.style.borderColor = '#e53e3e';
                    isValid = false;
                }
            }

            // Prevent form submission if validation fails
            if (!isValid) {
                event.preventDefault();

                // Scroll to first error
                const firstError = form.querySelector('.error-message[style*="display: block"]');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Clear errors on input
        emailInput.addEventListener('input', function () {
            emailError.style.display = 'none';
            emailInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
        });

        if (offreSelect) {
            offreSelect.addEventListener('input', function () {
              offreError.style.display = 'none';
                offreSelect.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            });
        }

        cvInput.addEventListener('input', function () {
            cvError.style.display = 'none';
            cvInput.style.borderColor = 'rgba(255, 255, 255, 0.1)';
        });
    });
</script>

<style>
    .error-message {
        color: #e53e3e;
        font-size: 0.8em;
        margin-top: 5px;
        padding: 5px 10px;
        background: rgba(229, 62, 62, 0.1);
        border-radius: 4px;
        border-left: 3px solid #e53e3e;
    }
</style>

<?php
// Nettoyer les erreurs de session après affichage
if (isset($_SESSION['form_erreurs'])) {
    unset($_SESSION['form_erreurs']);
}
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}

include '../View/templates/footerFront.php';
?>