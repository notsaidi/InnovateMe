<?php
// Include your models and controllers
include '../model/Idea.php';
include '../controller/IdeaC.php';
include '../controller/fileC.php';

// 1️⃣ Create controller objects
$ideaController = new IdeaC();  // Handles Idea table operations
$fileController = new fileC();  // Handles Resource (file) table operations

// 2️⃣ Create a new Idea object from form data and insert it into the database
$category = $_POST['category'] === 'Other' ? $_POST['otherCategory'] : $_POST['category'];
$idea = new Idea($_POST['title'], $_POST['description'], $category);
$idea_id = $ideaController->addIdea($idea);  // Returns the ID of the newly created idea

// 3️⃣ Handle uploaded files
if (isset($_FILES['cheminAcces']) && count($_FILES['cheminAcces']['name']) > 0) {

    $files = $_FILES['cheminAcces']; // Array of uploaded files from the form
    $nomfichier = $_POST['nomfichier']; // Single or multiple names

    $allFileNames = [];
    $allUniqueNames = [];

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['name'][$i] != "") {
            $tmpName = $files['tmp_name'][$i];
            $uniqueName = time() . '_' . $files['name'][$i]; // make unique
            move_uploaded_file($tmpName, "uploads/" . $uniqueName);

            $allFileNames[] = is_array($nomfichier) ? $nomfichier[$i] : $nomfichier;
            $allUniqueNames[] = $uniqueName;
        }
    }

    // Combine file info into a single string for database storage
    $combinedNames = implode(', ', $allFileNames);
    $combinedUniqueNames = implode(', ', $allUniqueNames);

    // Create file object (without type, since you removed it)
    $combinedFile = new file($combinedNames, $combinedUniqueNames);

    // Insert into database linked to idea
    $fileController->addIdeaf($combinedFile, $idea_id);
}

// Redirect after submission
header("Location: indexback.php");
exit();
?>
