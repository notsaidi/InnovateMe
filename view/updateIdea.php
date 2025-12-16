<?php
include '../controller/IdeaC.php';
$pc = new IdeaC();
$ps = new fileC();

// 1️⃣ Get the post data by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $ideaData = $pc->getIdeaById($id); // returns array
    if (!$ideaData) {
        die("Idea not found");
    }
} else {
    die("No ID provided");
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $ideaDataf= $ps->getIdeaByIdf($id); // returns array
   
    if (!$ideaDataf) {
        die("Idea not found");
    }
} else {
    die("No ID provided");
}

// 2️⃣ Handle form submission
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    // Call updateIdea with all required arguments
    $pc->updateIdea($id, $title, $description, $category, date('Y-m-d H:i:s'));

    // Redirect back to posts page
}
// 3 Handle form submission
if (isset($_POST['update'])) {
    $nomfichier = $_POST['nomfichier'];
    $cheminAcces = $_POST['cheminAcces'];
    

    // Call updateIdea with all required arguments
    $ps->updateIdeaf($id, $nomfichier,$cheminAcces, date('Y-m-d H:i:s'));

    // Redirect back to posts page
    header("Location: index.php#post");
    exit();
}
?>

<?php include 'header.php'; ?>

<section class="reports-section" id="update-idea">
    <style>
        /* Light blue button style for Update Idea */
        .blue-btn {
            background-color: #4da6ff; /* light blue */
            color: white;
            padding: 17px 24px; /* bigger button */
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: 500;
            font-size: 16px; /* larger text */

        }

        .blue-btn:hover {
            background-color: #80c1ff;
            transform: translateY(-2px);
        }

        /* Optional: form styling */
        .idea-form .form-group {
            margin-bottom: 15px;
        }

        .idea-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .idea-form input, .idea-form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .idea-form textarea {
            resize: vertical;
            min-height: 100px;
        }
        /* Persistent glow for Update Idea button */
.blue-btn {
    box-shadow: 0 0 8px rgba(12, 113, 146, 0.8); /* light blue glow, always visible */
    transition: all 0.2s ease;
}

/* Hover effect: stronger glow */
.blue-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px rgba(12, 113, 146, 0.8);
}

    </style>

    <div class="dashboard-container">
        <h2 class="section-title">Update Idea</h2>

        <form method="POST"  id="ideaForm" class="idea-form">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" value="<?= htmlspecialchars($ideaData['title']) ?>" >
                                <span class="error-msg" id="titleError"></span>
                                

            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea name="description" id="description" required><?= htmlspecialchars($ideaData['description']) ?></textarea>
                                <span class="error-msg" id="descriptionError"></span>

            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <input type="text" name="category" id="category" value="<?= htmlspecialchars($ideaData['category']) ?>" >
                                <span class="error-msg" id="categoryError"></span>

            </div>
            <h2 class="section-title">Update Idea's file</h2>
            <div class="form-group">
                <label for="nomfichier">nomfichier:</label>
                <input type="text" name="nomfichier" id="nomfichier" value="<?= htmlspecialchars($ideaDataf['nomfichier']) ?>">
                                    <span class="error-msg" id="nomfichierError"></span>

            </div>
             <div class="form-group">
                <label for="cheminAcces">cheminAcces:</label>
                <input type="text" name="cheminAcces" id="cheminAcces" value="<?= htmlspecialchars($ideaDataf['cheminAcces']) ?>">
                                    <span class="error-msg" id="cheminAccesError"></span>

            </div>

            <!-- Updated button -->
            <button type="submit" name="update" class="blue-btn">Update Idea</button>
        </form>
    </div>
</section>
<hr style="margin: 30px 0;">
<script>
    document.getElementById('ideaForm').addEventListener('submit', function(e) {
    let errors = []; 

    let valid = true; // default = OK


    // Get inputs
    const title = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();
    const category = document.getElementById('category').value;
    const nomfichier = document.getElementById('nomfichier').value.trim();
    const cheminAcces = document.getElementById('cheminAcces').value.trim();


    // --- TITLE ---
    if (title === '') {
        valid = false;
        document.getElementById('titleError').innerHTML = 'Title is required.';
    }

    // --- DESCRIPTION ---
    if (description === '') {
        valid = false;
        document.getElementById('descriptionError').innerHTML = 'Description is required.';
    }

    // --- CATEGORY ---
    if (category === '') {
        valid = false;
        document.getElementById('categoryError').innerHTML = 'Please select a category.';
    } 
    
    // --- NOMFICHIER ---
    if (nomfichier === '') {
        valid = false;
        document.getElementById('nomfichierError').innerHTML = 'File name is required.';
    }

   
    // --- CHEMIN ACCES ---
    if (cheminAcces === '') {
        valid = false;
        document.getElementById('cheminAccesError').innerHTML = 'Access path is required.';
    }

    // Stop form if errors exist
    if (!valid) {
        e.preventDefault();
    }
});

</script>

<?php include 'footer.php'; ?>
