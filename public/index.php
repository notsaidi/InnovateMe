<?php
// public/index.php - Le Contrôleur Frontal de l'application

// ----------------------------------------------------
// 1. Configurations & Inclusions de Base
// ----------------------------------------------------

// Définir la base du chemin
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR . '..');

// Démarrer la session si ce n'est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des Contrôleurs nécessaires
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR . 'OffreController.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR . 'CandidatureController.php';

// Inclusion des Models
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Offre.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Candidature.php';
include_once ROOT_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'Database.php';

// Inclusion des templates View
$HEADER_PATH = ROOT_PATH . DIRECTORY_SEPARATOR . 'View' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . 'headerFront.php';
$FOOTER_PATH = ROOT_PATH . DIRECTORY_SEPARATOR . 'View' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . 'footerFront.php';

// ----------------------------------------------------
// 2. Logique de Routage (Front Controller)
// ----------------------------------------------------

$controllerName = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// ----------------------------------------------------
// ROUTING: GESTION DES OFFRES (CRUD)
// ----------------------------------------------------
if ($controllerName === 'offre') {
    
    $controller = new OffreController();

    switch ($action) {
        case 'index':
            $controller->index();
            break;
        case 'details':
            $controller->details();
            break;
        case 'candidatures':
            $controller->candidatures();
            break;
        case 'ajouter':
            $controller->ajouter();
            break;
        case 'editer':
            $controller->editer();
            break;
        case 'supprimer':
            $controller->supprimer();
            break;
        default:
            $controller->index();
            break;
    }

// ----------------------------------------------------
// ROUTING: GESTION DES CANDIDATURES
// ----------------------------------------------------
} elseif ($controllerName === 'candidature') {
    
    $controller = new CandidatureController();

    switch ($action) {
        case 'index':
            $controller->index();
            break;
        case 'postuler':
            $controller->postuler();
            break;
        case 'traiter':
            $controller->traiter();
            break;
        case 'supprimer':
            $controller->supprimer();
            break;
        case 'succes':
            // Page de succès après candidature
            include $HEADER_PATH;
            ?>
            <div class="dashboard-section">
                <div class="dashboard-container">
                    <div style="text-align: center; padding: 60px 20px;">
                        <div style="font-size: 4em; margin-bottom: 20px;">🎉</div>
                        <h2 class="section-title">Candidature envoyée avec succès !</h2>
                        <p style="color: #a0a0a0; margin-bottom: 30px; font-size: 1.1em;">
                            Votre candidature a été enregistrée et sera traitée dans les plus brefs délais.
                            Vous recevrez une réponse par email.
                        </p>
                        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                            <a href="index.php" class="cta-button">🏠 Retour à l'accueil</a>
                            <a href="index.php?controller=offre&action=index" class="cta-button" style="background: var(--accent-light);">
                                💼 Voir les offres
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            include $FOOTER_PATH;
            break;
        default:
            $controller->index();
            break;
    }

// ----------------------------------------------------
// ROUTING: PAGE D'ACCUEIL (TEMPLATE LANDING PAGE)
// ----------------------------------------------------
} else {
    
    // Charger les données pour la page d'accueil
    $offreController = new OffreController();
    $candidatureController = new CandidatureController();
    
    // Récupérer toutes les offres
    $offres = $offreController->getAll();
    
    // Prendre les 6 premières offres pour l'affichage
    $listOffres = is_array($offres) ? array_slice($offres, 0, 6) : [];
    
    // Récupérer les candidatures pour les statistiques
    $candidatures = $candidatureController->getAll();
    $candidaturesArray = is_array($candidatures) ? $candidatures : [];
    
    // Calculer les statistiques
    $stats = [
        'total' => count($candidaturesArray),
        'en_attente' => count(array_filter($candidaturesArray, function($c) {
            if (is_object($c)) {
                return $c->getStatut() === 'En attente';
            }
            return isset($c['statut']) && $c['statut'] === 'En attente';
        })),
        'acceptees' => count(array_filter($candidaturesArray, function($c) {
            if (is_object($c)) {
                return $c->getStatut() === 'Acceptée';
            }
            return isset($c['statut']) && $c['statut'] === 'Acceptée';
        })),
        'refusees' => count(array_filter($candidaturesArray, function($c) {
            if (is_object($c)) {
                return $c->getStatut() === 'Refusée';
            }
            return isset($c['statut']) && $c['statut'] === 'Refusée';
        }))
    ];
    
    // Inclusion du header
    include $HEADER_PATH; 
?>
<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Bienvenue sur InnovateMe</h1>
            <p>La plateforme qui connecte les innovateurs avec les entreprises visionnaires. 
               Découvrez les dernières offres d'emploi et postulez en quelques clics.</p>
            <div style="display: flex; gap: 15px; margin-top: 30px; flex-wrap: wrap;">
                <a href="#offers" class="cta-button">📋 Voir les Offres</a>
                <a href="index.php?controller=offre&action=index" class="cta-button" style="background: var(--accent-light);">
                    💼 Explorer les Opportunités
                </a>
                <a href="admin.php" class="cta-button" style="background: #4a5568;">
                    ⚙️ Espace Admin
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="city-container">
                <div class="building building1">
                    <div class="building-fill"></div>
                    <div class="building-windows"></div>
                </div>
                <div class="building building2">
                    <div class="building-fill"></div>
                    <div class="building-windows"></div>
                </div>
                <div class="building building3">
                    <div class="building-fill"></div>
                    <div class="building-windows"></div>
                </div>
                <div class="building building4">
                    <div class="building-fill"></div>
                    <div class="building-windows"></div>
                </div>
                <div class="neon-line neon-line1"></div>
                <div class="neon-line neon-line2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Section -->
<section class="dashboard-section" id="dashboard">
    <div class="dashboard-container">
        <h2 class="section-title">Tableau de Bord</h2>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">💼</div>
                    <div>
                        <div class="stat-title">Offres d'Emploi</div>
                        <div class="stat-value"><?= count($offres) ?></div>
                        <div class="stat-description">Offres actives publiées</div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">📄</div>
                    <div>
                        <div class="stat-title">Candidatures</div>
                        <div class="stat-value"><?= $stats['total'] ?></div>
                        <div class="stat-description">Total des candidatures</div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">⏳</div>
                    <div>
                        <div class="stat-title">En Attente</div>
                        <div class="stat-value"><?= $stats['en_attente'] ?></div>
                        <div class="stat-description">Candidatures à traiter</div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">✅</div>
                    <div>
                        <div class="stat-title">Acceptées</div>
                        <div class="stat-value"><?= $stats['acceptees'] ?></div>
                        <div class="stat-description">Candidatures validées</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Rapides -->
        <div style="text-align: center; margin: 40px 0;">
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <a href="index.php?controller=offre&action=ajouter" class="cta-button" style="background: var(--accent);">
                    ➕ Ajouter une offre
                </a>
                <a href="index.php?controller=offre&action=index" class="cta-button" style="background: var(--accent-light);">
                    🔍 Parcourir les offres
                </a>
                <a href="admin.php" class="cta-button" style="background: #38a169;">
                    📊 Tableau de bord admin
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Offres Récentes Section -->
<section class="reports-section" id="offers"> 
    <div class="dashboard-container">
        <h2 class="section-title">Offres d'Emploi Récentes</h2> 
        
        <?php if (!empty($listOffres)): ?>
            <div class="stats-grid">
                <?php foreach ($listOffres as $offre): ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">💼</div>
                            <div>
                                <div class="stat-title"><?= htmlspecialchars($offre->titre) ?></div>
                                <div class="stat-category">
                                    <span style="background: <?= $offre->id_entreprise == 1 ? '#3182ce' : '#38a169' ?>; 
                                          color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8em;">
                                        <?= htmlspecialchars($offre->id_entreprise == 1 ? 'TechCorp' : 'Innovate Inc.') ?>
                                    </span>
                                </div>
                                <div class="stat-description">
                                    <?= htmlspecialchars(substr($offre->description, 0, 80)) ?>
                                    <?= strlen($offre->description) > 80 ? '...' : '' ?>
                                </div>
                                <div class="stat-date"><?= htmlspecialchars($offre->date_publication) ?></div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 15px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                            <a href="index.php?controller=offre&action=details&id=<?= $offre->id ?>" class="cta-button" style="font-size: 0.9em;">
                                👁️ Voir Détails
                            </a>
                            <a href="index.php?controller=candidature&action=postuler&id_offre=<?= $offre->id ?>" class="cta-button" style="background: var(--accent-light); font-size: 0.9em;">
                                📄 Postuler
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php?controller=offre&action=index" class="cta-button" style="background: #4a5568;">
                    📋 Voir toutes les offres
                </a>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; color: #a0a0a0;">
                <div style="font-size: 3em; margin-bottom: 20px;">💼</div>
                <h3 style="color: #ffffff; margin-bottom: 15px;">Aucune offre disponible</h3>
                <p style="margin-bottom: 25px;">Il n'y a actuellement aucune offre d'emploi publiée.</p>
                <a href="index.php?controller=offre&action=ajouter" class="cta-button">
                    ➕ Créer la première offre
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section" id="contact">
    <div class="contact-grid">
        <div class="contact-info">
            <h3>Équipe de Développement</h3>
            <div class="contact-item">
                <div class="contact-icon">👥</div>
                <div class="contact-details">
                    <h4>Créateurs</h4>
                    <p>Anas Saidi, Eya Dhkil, Mohamed Ali Aniba, Khadija Cherif</p>
                </div>
            </div>

            <h3>Contactez-nous</h3>
            <div class="contact-item">
                <div class="contact-icon">📧</div>
                <div class="contact-details">
                    <h4>Email</h4>
                    <p>InnovateMe@gmail.com</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">📞</div>
                <div class="contact-details">
                    <h4>Téléphone</h4>
                    <p>+212 636 490</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">🌐</div>
                <div class="contact-details">
                    <h4>Support</h4>
                    <p>Disponible du lundi au vendredi, 9h-18h</p>
                </div>
            </div>
        </div>
        
        <div class="contact-form">
            <h3 style="margin-bottom: 20px;">Envoyez-nous un message</h3>
            <form id="contactForm">
                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name">
                    <span class="error-message" id="nameError"></span>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email">
                    <span class="error-message" id="emailError"></span>
                </div>
                <div class="form-group">
                    <label for="subject">Sujet</label>
                    <input type="text" id="subject" name="subject">
                    <span class="error-message" id="subjectError"></span>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message"></textarea>
                    <span class="error-message" id="messageError"></span>
                </div>
                <button type="submit" class="cta-button" style="width: 100%; justify-content: center;">
                    📤 Envoyer le message
                </button>
            </form>
        </div>
    </div>
</section>

<style>
    .error-message {
        color: #e53e3e;
        font-size: 0.85em;
        display: block;
        margin-top: 5px;
        min-height: 20px;
    }
    
    .form-group input.invalid,
    .form-group textarea.invalid {
        border: 2px solid #e53e3e;
    }
    
    .form-group input.valid,
    .form-group textarea.valid {
        border: 2px solid #38a169;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const subjectInput = document.getElementById('subject');
    const messageInput = document.getElementById('message');
    
    // Email validation regex pattern
    const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    // Validate email function
    function validateEmail(email) {
        return emailRegex.test(email);
    }
    
    // Show error message
    function showError(input, message) {
        const errorElement = document.getElementById(input.id + 'Error');
        errorElement.textContent = message;
        input.classList.add('invalid');
        input.classList.remove('valid');
    }
    
    // Show success
    function showSuccess(input) {
        const errorElement = document.getElementById(input.id + 'Error');
        errorElement.textContent = '';
        input.classList.remove('invalid');
        input.classList.add('valid');
    }
    
    // Validate name
    function validateName() {
        const nameValue = nameInput.value.trim();
        if (nameValue === '') {
            showError(nameInput, 'Le nom est obligatoire.');
            return false;
        } else if (nameValue.length < 2) {
            showError(nameInput, 'Le nom doit contenir au moins 2 caractères.');
            return false;
        } else {
            showSuccess(nameInput);
            return true;
        }
    }
    
    // Validate email with JavaScript
    function validateEmailField() {
        const emailValue = emailInput.value.trim();
        if (emailValue === '') {
            showError(emailInput, 'L\'email est obligatoire.');
            return false;
        } else if (!validateEmail(emailValue)) {
            showError(emailInput, 'Veuillez entrer une adresse email valide (ex: exemple@domaine.com).');
            return false;
        } else {
            showSuccess(emailInput);
            return true;
        }
    }
    
    // Validate subject
    function validateSubject() {
        const subjectValue = subjectInput.value.trim();
        if (subjectValue === '') {
            showError(subjectInput, 'Le sujet est obligatoire.');
            return false;
        } else if (subjectValue.length < 3) {
            showError(subjectInput, 'Le sujet doit contenir au moins 3 caractères.');
            return false;
        } else {
            showSuccess(subjectInput);
            return true;
        }
    }
    
    // Validate message
    function validateMessage() {
        const messageValue = messageInput.value.trim();
        if (messageValue === '') {
            showError(messageInput, 'Le message est obligatoire.');
            return false;
        } else if (messageValue.length < 10) {
            showError(messageInput, 'Le message doit contenir au moins 10 caractères.');
            return false;
        } else {
            showSuccess(messageInput);
            return true;
        }
    }
    
    // Real-time validation on blur (when field loses focus)
    nameInput.addEventListener('blur', validateName);
    emailInput.addEventListener('blur', validateEmailField);
    subjectInput.addEventListener('blur', validateSubject);
    messageInput.addEventListener('blur', validateMessage);
    
    // Clear errors when user starts typing
    nameInput.addEventListener('input', function() {
        if (nameInput.classList.contains('invalid')) {
            const errorElement = document.getElementById('nameError');
            errorElement.textContent = '';
            nameInput.classList.remove('invalid', 'valid');
        }
    });
    
    emailInput.addEventListener('input', function() {
        if (emailInput.classList.contains('invalid')) {
            const errorElement = document.getElementById('emailError');
            errorElement.textContent = '';
            emailInput.classList.remove('invalid', 'valid');
        }
    });
    
    subjectInput.addEventListener('input', function() {
        if (subjectInput.classList.contains('invalid')) {
            const errorElement = document.getElementById('subjectError');
            errorElement.textContent = '';
            subjectInput.classList.remove('invalid', 'valid');
        }
    });
    
    messageInput.addEventListener('input', function() {
        if (messageInput.classList.contains('invalid')) {
            const errorElement = document.getElementById('messageError');
            errorElement.textContent = '';
            messageInput.classList.remove('invalid', 'valid');
        }
    });
    
    // Form submission
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all fields
        const isNameValid = validateName();
        const isEmailValid = validateEmailField();
        const isSubjectValid = validateSubject();
        const isMessageValid = validateMessage();
        
        // If all fields are valid
        if (isNameValid && isEmailValid && isSubjectValid && isMessageValid) {
            // Show success message
            alert('✅ Message envoyé avec succès!\n\nNous vous répondrons dans les plus brefs délais.');
            
            // Reset form
            contactForm.reset();
            
            // Remove validation classes
            [nameInput, emailInput, subjectInput, messageInput].forEach(input => {
                input.classList.remove('valid', 'invalid');
                const errorElement = document.getElementById(input.id + 'Error');
                errorElement.textContent = '';
            });
            
            // In a real application, you would send the data to a server here
            // Example:
            // fetch('/send-contact.php', {
            //     method: 'POST',
            //     body: new FormData(contactForm)
            // }).then(response => response.json())
            //   .then(data => console.log(data));
        } else {
            // Show error message
            alert('❌ Veuillez corriger les erreurs dans le formulaire.');
        }
    });
});
</script>

<?php 
    // Inclusion du footer
    include $FOOTER_PATH; 
}
?>