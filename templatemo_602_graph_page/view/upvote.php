<?php
include '../controller/IdeaC.php';

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID not received']);
    exit;
}

$id = intval($_POST['id']);
$ideaC = new IdeaC();
$votes = $ideaC->addVote($id);

echo json_encode(['success' => true, 'votes' => $votes]);
