<?php
header("Content-Type: application/json");
require_once("../model/EventModel.php");  // only class Event
require_once("../config.php");

session_start();

$db = config::getConnexion();
$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? null;

/* ===========================================================
    CONTROLLER FUNCTIONS (ALL CRUD HERE)
   ===========================================================*/

function createEvent($data, $db)
{
    $sql = "INSERT INTO events (title, date, location, img, description, type)
            VALUES (:title, :date, :location, :img, :description, :type)";
    $query = $db->prepare($sql);
    return $query->execute($data);
}

function getEvents($db, $filters = [])
{
    $sql = "SELECT DISTINCT e.* FROM events e";
    $params = [];
    $whereParts = [];

    // Filter by Type
    if (!empty($filters['type'])) {
        $whereParts[] = "e.type = :type";
        $params['type'] = $filters['type'];
    }

    // Filter by Sponsor
    if (!empty($filters['sponsor'])) {
        // Find events that have a sponsor matching the name
        $whereParts[] = "e.id IN (SELECT eventId FROM sponsoring WHERE company LIKE :sponsor)";
        $params['sponsor'] = "%" . $filters['sponsor'] . "%";
    }

    if (!empty($whereParts)) {
        $sql .= " WHERE " . implode(" AND ", $whereParts);
    }

    // Sorting
    $sort = $filters['sort'] ?? 'date_desc';
    switch ($sort) {
        case 'date_asc':
            $sql .= " ORDER BY date ASC";
            break;
        case 'date_desc':
            $sql .= " ORDER BY date DESC";
            break;
        case 'title_asc':
            $sql .= " ORDER BY title ASC";
            break;
        default:
            $sql .= " ORDER BY id DESC"; // default
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $events = $stmt->fetchAll();

    // Fetch comments for each event (keeping previous logic)
    foreach ($events as &$event) {
        $stmtC = $db->prepare("SELECT * FROM comments WHERE eventId = :id ORDER BY date_commented DESC LIMIT 3");
        $stmtC->execute(["id" => $event['id']]);
        $event['comments'] = $stmtC->fetchAll();
    }
    return $events;
}

function getEventById($id, $db)
{
    $sql = "SELECT * FROM events WHERE id=:id";
    $query = $db->prepare($sql);
    $query->execute(["id" => $id]);
    return $query->fetch();
}

function updateEvent($id, $data, $db)
{
    $data["id"] = $id;
    $sql = "UPDATE events SET 
            title=:title, date=:date, location=:location, img=:img, description=:description, type=:type
            WHERE id=:id";
    $query = $db->prepare($sql);
    return $query->execute($data);
}

function deleteEvent($id, $db)
{
    $sql = "DELETE FROM events WHERE id=:id";
    $query = $db->prepare($sql);
    return $query->execute(["id" => $id]);
}

function addParticipant($eventId, $name, $email, $db)
{
    $sql = "INSERT INTO participants (eventId, name, email, date_inscription)
            VALUES (:eventId, :name, :email, NOW())";

    $query = $db->prepare($sql);
    return $query->execute([
        "eventId" => $eventId,
        "name" => $name,
        "email" => $email
    ]);
}

/* ===========================================================
    ROUTER
   ===========================================================*/

switch ($action) {

    case "create":
        if ($method === "POST") {
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
                echo json_encode(["success" => false, "message" => "Unauthorized"]);
                exit;
            }
            $input = json_decode(file_get_contents("php://input"), true);

            // Generate AI image based on description
            $descriptionEncoded = urlencode($input['description']);
            $input['img'] = "https://image.pollinations.ai/prompt/" . $descriptionEncoded;

            createEvent($input, $db);
            echo json_encode(["success" => true]);
        }
        break;

    case "read":
        if ($method === "GET") {
            if (isset($_GET["id"])) {
                echo json_encode(getEventById($_GET["id"], $db));
            } else {
                echo json_encode(getEvents($db, $_GET));
            }
        }
        break;

    case "update":
        if ($method === "POST") {
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
                echo json_encode(["success" => false, "message" => "Unauthorized"]);
                exit;
            }
            $id = $_GET["id"] ?? null;
            $input = json_decode(file_get_contents("php://input"), true);

            echo json_encode(["success" => updateEvent($id, $input, $db)]);
        }
        break;


    case "delete":
        if ($method === "DELETE") {
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
                echo json_encode(["success" => false, "message" => "Unauthorized"]);
                exit;
            }
            $id = $_GET["id"] ?? null;
            echo json_encode(["success" => deleteEvent($id, $db)]);
        }
        break;

    case "join":
        if ($method === "POST") {
            // Optional: Check if logged in. For now, allowing all as per 'each user can participate' but usually implies logged in user.
            // If we want to force login:
            /*
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(["success" => false, "message" => "Not logged in"]);
                exit;
            }
            */
            $input = json_decode(file_get_contents("php://input"), true);
            addParticipant($input["eventId"], $input["name"], $input["email"], $db);
            echo json_encode(["success" => true]);
        }
        break;

    case "sponsor":
        if ($method === "POST") {
            $input = json_decode(file_get_contents("php://input"), true);

            $sql = "INSERT INTO sponsoring (eventId, company, email, amount, message, date_sponsoring)
                    VALUES (:eventId, :company, :email, :amount, :message, NOW())";

            $query = $db->prepare($sql);
            $query->execute($input);

            echo json_encode(["success" => true]);
        }
        break;
    case "comment":
        if ($method === "POST") {
            $input = json_decode(file_get_contents("php://input"), true);

            $sql = "INSERT INTO comments (eventId, name, rating, comment)
                VALUES (:eventId, :name, :rating, :comment)";

            $query = $db->prepare($sql);
            $query->execute([
                "eventId" => $input["eventId"],
                "name" => $input["name"],
                "rating" => $input["rating"],
                "comment" => $input["comment"]
            ]);

            echo json_encode(["success" => true]);
        }
        break;

    case "getComments":
        if ($method === "GET") {
            $eventId = $_GET["eventId"];
            $stmt = $db->prepare("SELECT * FROM comments WHERE eventId = :id ORDER BY date_commented DESC");
            $stmt->execute(["id" => $eventId]);
            echo json_encode($stmt->fetchAll());
        }
        break;


    default:
        echo json_encode(["success" => false, "message" => "Invalid action"]);
}
?>