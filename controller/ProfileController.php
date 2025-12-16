<?php
header('Content-Type: application/json');
session_start();

require_once '../config.php';
require_once '../model/UserModel.php';

class ProfileController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getProfile($user_id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return ['success' => false, 'message' => 'Profile not found', 'profile' => null];
        }

        return ['success' => true, 'profile' => $row];
    }

    public function updateProfile($user_id, array $data)
    {
        // Check if user exists
        $checkStmt = $this->pdo->prepare("SELECT id FROM users WHERE id = ?");
        $checkStmt->execute([$user_id]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$exists) {
            return ['success' => false, 'message' => 'User not found'];
        }

        // Prepare update fields
        $fields = [];
        $params = [];

        // Only update fields that are provided
        if (isset($data['phone'])) {
            $fields[] = "phone = ?";
            $params[] = $data['phone'] ?: null;
        }

        if (isset($data['address'])) {
            $fields[] = "address = ?";
            $params[] = $data['address'] ?: null;
        }

        if (isset($data['bio'])) {
            $fields[] = "bio = ?";
            $params[] = $data['bio'] ?: null;
        }

        if (isset($data['avatar'])) {
            $fields[] = "avatar = ?";
            $params[] = $data['avatar'] ?: null;
        }

        if (empty($fields)) {
            return ['success' => false, 'message' => 'No data to update'];
        }

        // Add user_id as last parameter
        $params[] = $user_id;

        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET " . implode(', ', $fields) . " 
            WHERE id = ?
        ");

        $ok = $stmt->execute($params);

        if (!$ok) {
            error_log("Profile update failed for user_id: $user_id");
            return ['success' => false, 'message' => 'Failed to update profile'];
        }

        return ['success' => true, 'message' => 'Profile updated successfully'];
    }
}

// Dispatch procedural code for compatibility with existing endpoints
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $_GET['action'] ?? $input['action'] ?? '';

$pdo = config::getConnexion();
$controller = new ProfileController($pdo);

try {
    // Get user_id from session or input
    $user_id = $_SESSION['user_id'] ?? ($input['user_id'] ?? ($_GET['user_id'] ?? null));

    if (!$user_id) {
        throw new Exception('User ID required');
    }

    // Convert to int
    $user_id = (int) $user_id;

    switch ($action) {
        case 'get_profile':
        case 'get':
            $res = $controller->getProfile($user_id);
            break;

        case 'update_profile':
        case 'update':
            $res = $controller->updateProfile($user_id, $input);
            break;

        default:
            $res = ['success' => false, 'message' => 'Unknown action'];
    }
} catch (Exception $e) {
    error_log("ProfileController error: " . $e->getMessage());
    $res = ['success' => false, 'message' => $e->getMessage()];
}

echo json_encode($res);
?>