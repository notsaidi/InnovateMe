<?php
// Views/offres/form.php
// Ce fichier est inclus par ajouter.php et editer.php

// Le titre de la page (défini dans le contrôleur)
$pageTitle = $pageTitle ?? "Formulaire d'Offre";

// L'action du formulaire (Ajouter ou Editer)
$formAction = $formAction ?? ($_SERVER['SCRIPT_NAME'] . '?controller=offre&action=ajouter');

// L'objet $offre est utilisé pour pré-remplir les champs en cas d'édition
// Si $offre est null, on utilise $_POST pour récupérer les données après une erreur de validation.
$titreValue = $offre->titre ?? $_POST['titre'] ?? '';
$descriptionValue = $offre->description ?? $_POST['description'] ?? '';
$entrepriseIdValue = $offre->id_entreprise ?? $_POST['id_entreprise'] ?? '';

// Le texte du bouton de soumission
$submitText = $submitText ?? "Créer l'Offre"; 
?>

<h2><?= htmlspecialchars($pageTitle) ?></h2>

<?php 
// Affichage des erreurs de validation PHP
if (!empty($erreurs)): ?>
    <div class="error-message">
        <?php foreach ($erreurs as $erreur) { echo "<p>" . $erreur . "</p>"; } ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($formAction) ?>">
    
    <label for="titre">Titre (min 5 chars):</label><br>
    <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titreValue) ?>"><br><br>
    
    <label for="description">Description:</label><br>
    <textarea id="description" name="description"><?= htmlspecialchars($descriptionValue) ?></textarea><br><br>
    
    <label for="id_entreprise">Entreprise :</label><br>
    <select id="id_entreprise" name="id_entreprise">
        <option value="1" <?= ($entrepriseIdValue == 1) ? 'selected' : '' ?>>TechCorp (ID 1)</option>
        <option value="2" <?= ($entrepriseIdValue == 2) ? 'selected' : '' ?>>Innovate Inc. (ID 2)</option>
    </select><br><br>
    
    <button type="submit"><?= htmlspecialchars($submitText) ?></button>
</form>