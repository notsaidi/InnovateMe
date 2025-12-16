<?php
require_once("../model/AdminModelsd.php");
require_once("../model/EventModel.php");
require_once("../config.php");

$db = config::getConnexion();
$action = $_GET["action"] ?? "dashboard";

// ---------- ROUTER ----------
switch ($action) {

    // DASHBOARD
    case "dashboard":
        include "../view/adminDashboard.php";
        break;

    // ---------- EVENTS ----------
    case "list":
        $events = $db->query("SELECT * FROM events ORDER BY id DESC")->fetchAll();
        include "../view/adminEvents.php";
        break;

    case "create":
        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // VALIDATION
            if (empty($_POST["title"]))
                $errors["title"] = "Title is required";
            if (empty($_POST["date"]))
                $errors["date"] = "Date is required";
            if (empty($_POST["location"]))
                $errors["location"] = "Location is required";

            if (!empty($_POST["email"]) && !filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                $errors["email"] = "Invalid email format";
            }

            if (empty($errors)) {
                $title = $_POST["title"];
                $date = $_POST["date"];
                $location = $_POST["location"];
                $description = $_POST["description"];
                $img = trim($_POST["img"]); // Important: trim whitespace

                // Add default type since admin form doesn't have it yet, or add it to form later
                $type = $_POST["type"] ?? 'Other';

                // AI Image Generation if img is empty
                if (empty($img) && !empty($description)) {
                    // Clean description for better prompts and to remove HTML tags
                    $cleanDesc = strip_tags($description);
                    $cleanDesc = preg_replace('/\s+/', ' ', $cleanDesc);

                    // Truncate description for prompt
                    // URL encoding converts chars to %XX, expanding length. 
                    // Limiting source text to 70 chars ensures final URL fits safely in VARCHAR(255).
                    $prompt = (function_exists('mb_substr')) ? mb_substr($cleanDesc, 0, 70) : substr($cleanDesc, 0, 70);

                    $img = "https://image.pollinations.ai/prompt/" . urlencode($prompt);
                }

                $ev = new Event(
                    null,
                    $title,
                    $date,
                    $location,
                    $img,
                    $description,
                    $type
                );

                // DEBUGGING REMOVED

                $stmt = $db->prepare("INSERT INTO events(title,date,location,img,description,type) 
                                    VALUES (:title,:date,:location,:img,:description,:type)");
                $stmt->execute([
                    "title" => $ev->getTitle(),
                    "date" => $ev->getDate(),
                    "location" => $ev->getLocation(),
                    "img" => $ev->getImg(),
                    "description" => $ev->getDescription(),
                    "type" => $ev->getType()
                ]);
                header("Location: adminControllerd.php?action=list");
                exit;
            }
        }
        include "../view/adminCreate.php";
        break;

    case "edit":
        $id = $_GET["id"];
        $event = $db->prepare("SELECT * FROM events WHERE id=:id");
        $event->execute(["id" => $id]);
        $event = $event->fetch();
        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            if (empty($_POST["title"]))
                $errors["title"] = "Title is required";
            if (empty($_POST["date"]))
                $errors["date"] = "Date is required";
            if (empty($_POST["location"]))
                $errors["location"] = "Location is required";

            if (empty($errors)) {
                $stmt = $db->prepare("UPDATE events 
                        SET title=:title,date=:date,location=:location,img=:img,description=:description 
                        WHERE id=:id");
                $stmt->execute([
                    "id" => $id,
                    "title" => $_POST["title"],
                    "date" => $_POST["date"],
                    "location" => $_POST["location"],
                    "img" => $_POST["img"],
                    "description" => $_POST["description"]
                ]);
                header("Location: adminControllerd.php?action=list");
                exit;
            }
        }
        include "../view/adminEdit.php";
        break;

    case "delete":
        $id = $_GET["id"];
        $stmt = $db->prepare("DELETE FROM events WHERE id=:id");
        $stmt->execute(["id" => $id]);
        header("Location: adminControllerd.php?action=list");
        exit;

    // ---------- PARTICIPANTS ----------
    case "participants":
        $participants = $db->query("
            SELECT p.*, e.title AS event_title 
            FROM participants p 
            LEFT JOIN events e ON p.eventId=e.id 
            ORDER BY p.id DESC
        ")->fetchAll();
        include "../view/adminParticipants.php";
        break;

    case "deleteParticipant":
        $id = $_GET["id"];
        $stmt = $db->prepare("DELETE FROM participants WHERE id=:id");
        $stmt->execute(["id" => $id]);
        header("Location: adminController.php?action=participants");
        exit;

    // ---------- EDIT PARTICIPANT ----------
    case "editParticipant":
        $id = $_GET["id"];
        $participant = $db->prepare("SELECT * FROM participants WHERE id=:id");
        $participant->execute(["id" => $id]);
        $participant = $participant->fetch();

        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            if (empty($_POST["name"]))
                $errors["name"] = "Name is required";
            if (empty($_POST["email"]))
                $errors["email"] = "Email is required";
            if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))
                $errors["email"] = "Invalid email format";

            if (empty($_POST["eventId"]))
                $errors["eventId"] = "Event is required";
            if (empty($_POST["date"]))
                $errors["date"] = "Date is required";

            if (empty($errors)) {
                $stmt = $db->prepare("UPDATE participants 
                    SET name=:name,email=:email,eventId=:eventId,date_inscription=:date 
                    WHERE id=:id");
                $stmt->execute([
                    "id" => $id,
                    "name" => $_POST["name"],
                    "email" => $_POST["email"],
                    "eventId" => $_POST["eventId"],
                    "date" => $_POST["date"]
                ]);
                header("Location: adminController.php?action=participants");
                exit;
            }
        }

        $events = $db->query("SELECT * FROM events")->fetchAll();
        include "../view/adminEditParticipant.php";
        break;

    // ---------- SPONSORS ----------
    case "sponsors":
        $sponsors = $db->query("
            SELECT s.*, e.title AS event_title 
            FROM sponsoring s 
            LEFT JOIN events e ON s.eventId=e.id 
            ORDER BY s.id DESC")->fetchAll();
        include "../view/adminSponsors.php";
        break;

    case "deleteSponsor":
        $id = $_GET["id"];
        $stmt = $db->prepare("DELETE FROM sponsoring WHERE id=:id");
        $stmt->execute(["id" => $id]);
        header("Location: adminController.php?action=sponsors");
        exit;

    // ---------- EDIT SPONSOR ----------
    case "editSponsor":
        $id = $_GET["id"];
        $sponsor = $db->prepare("SELECT * FROM sponsoring WHERE id=:id");
        $sponsor->execute(["id" => $id]);
        $sponsor = $sponsor->fetch();

        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            if (empty($_POST["company"]))
                $errors["company"] = "Company is required";
            if (empty($_POST["email"]))
                $errors["email"] = "Email required";
            if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))
                $errors["email"] = "Invalid email";

            if (empty($_POST["amount"]))
                $errors["amount"] = "Amount required";
            if ($_POST["amount"] <= 0)
                $errors["amount"] = "Amount must be > 0";

            if (empty($_POST["eventId"]))
                $errors["eventId"] = "Event required";
            if (empty($_POST["date"]))
                $errors["date"] = "Date required";

            if (empty($errors)) {
                $stmt = $db->prepare("
                    UPDATE sponsoring 
                    SET company=:company,email=:email,amount=:amount,message=:message,
                        eventId=:eventId,date_sponsoring=:date 
                    WHERE id=:id
                ");
                $stmt->execute([
                    "id" => $id,
                    "company" => $_POST["company"],
                    "email" => $_POST["email"],
                    "amount" => $_POST["amount"],
                    "message" => $_POST["message"],
                    "eventId" => $_POST["eventId"],
                    "date" => $_POST["date"]
                ]);
                header("Location: adminController.php?action=sponsors");
                exit;
            }
        }

        $events = $db->query("SELECT * FROM events")->fetchAll();
        include "../view/adminEditSponsor.php";
        break;

    // ---------- COMMENTS ----------
    case "comments":
        $comments = $db->query("
            SELECT c.*, e.title AS event_title
            FROM comments c
            LEFT JOIN events e ON c.eventId = e.id
            ORDER BY c.id DESC
        ")->fetchAll();
        include "../view/adminComments.php";
        break;

    case "deleteComment":
        $id = $_GET["id"];
        $stmt = $db->prepare("DELETE FROM comments WHERE id=:id");
        $stmt->execute(["id" => $id]);
        header("Location: adminControllerd.php?action=comments");
        exit;

    // ---------- EDIT COMMENT ----------
    // ---------- SETTINGS & PROFILE ----------
    case "profile":
        include "../view/adminProfile.php";
        break;

    case "settings":
        include "../view/adminSettings.php";
        break;

    case "editComment":
        // ... existing editComment code ...
        $id = $_GET["id"]; // re-declare to be safe or just standard block flow

        $comment = $db->prepare("SELECT * FROM comments WHERE id=:id");
        $comment->execute(["id" => $id]);
        $comment = $comment->fetch();

        $events = $db->query("SELECT * FROM events")->fetchAll();

        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            if (empty($_POST["name"]))
                $errors["name"] = "Name is required";
            if (empty($_POST["rating"]))
                $errors["rating"] = "Rating required";
            if (empty($_POST["comment"]))
                $errors["comment"] = "Comment required";
            if (empty($_POST["eventId"]))
                $errors["eventId"] = "Event required";
            if (empty($_POST["date"]))
                $errors["date"] = "Date required";

            if (empty($errors)) {
                $stmt = $db->prepare("
                    UPDATE comments 
                    SET name=:name, rating=:rating, comment=:comment, eventId=:eventId, date_commented=:date 
                    WHERE id=:id
                ");
                $stmt->execute([
                    "id" => $id,
                    "name" => $_POST["name"],
                    "rating" => $_POST["rating"],
                    "comment" => $_POST["comment"],
                    "eventId" => $_POST["eventId"],
                    "date" => $_POST["date"]
                ]);

                header("Location: adminControllerd.php?action=comments");
                exit;
            }
        }

        include "../view/adminEditComment.php";
        break;
}
?>