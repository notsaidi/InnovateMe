<?php include 'header.php'; ?>
<?php
include '../controller/IdeaC.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $pc = new IdeaC();

    if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {

        // Delete and show success
        $pc->deleteIdea($id);
        $messageTitle = "Idea Deleted";
        $messageText = "The idea has been successfully deleted.";
        $button = "<a href='indexback.php#post' class='cta-button return-btn'>Return to Ideas Feed</a>";

    } else {

        // Ask for confirmation
        $messageTitle = "Confirm Deletion";
        $messageText = "Are you sure you want to delete this idea?";
        $button = "
            <a href='deleteIdeaback.php?id={$id}&confirm=yes' class='cta-button delete-btn'>Yes, Delete</a>
            <a href='indexback.php#post' class='cta-button cancel-btn'>Cancel</a>
        ";
    }

} else {

    // No ID provided
    $messageTitle = "No Idea Selected";
    $messageText = "No idea ID was provided.";
    $button = "<a href='indexback.php#post' class='cta-button return-btn'>Return to Ideas Feed</a>";
}
?>

<div class="confirmation-container">
    <h2><?= $messageTitle ?></h2>
    <p><?= $messageText ?></p>
    <div class="button-group"><?= $button ?></div>
</div>

<style>
/* Container centers content vertically and horizontally */
.confirmation-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    min-height: 70vh;
    padding: 30px;
    background: #52eaf0ff; /* light blue background */
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    margin: 50px auto;
    max-width: 500px;
}

/* Title styling */
.confirmation-container h2 {
    font-size: 28px;
    margin-bottom: 15px;
    color: #005bb5; /* darker blue title */
}

/* Message text */
.confirmation-container p {
    font-size: 18px;
    margin-bottom: 25px;
    color: #003366;
}

/* Button group spacing */
.button-group a {
    margin: 0 10px;
    padding: 12px 22px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    color: white;
    transition: all 0.2s ease;
}

/* Specific button colors */
.button-group a.return-btn {
    background: #0073e6;
    box-shadow: 0 0 8px rgba(0,115,230,0.8);
}
.button-group a.return-btn:hover {
    background: #005bb5;
    box-shadow: 0 0 12px rgba(0,91,181,0.9);
}

.button-group a.delete-btn {
    background: #0099ff;
    box-shadow: 0 0 8px rgba(0,153,255,0.8);
}
.button-group a.delete-btn:hover {
    background: #006fcc;
    box-shadow: 0 0 12px rgba(0,111,204,0.9);
}

.button-group a.cancel-btn {
    background: #3399ff;
    box-shadow: 0 0 8px rgba(51,153,255,0.8);
}
.button-group a.cancel-btn:hover {
    background: #1a75ff;
    box-shadow: 0 0 12px rgba(26,117,255,0.9);
}
</style>

<?php include 'footer.php'; ?>
