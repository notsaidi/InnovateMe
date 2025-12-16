<?php
header('Content-Type: application/json');
session_start();

require_once '../config.php';
require_once '../model/UserModel.php';
require_once '../model/EntrepriseModel.php';

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin only.']);
    exit;
}

$userModel = new UserModel($pdo);
$input = json_decode(file_get_contents('php://input'), true);
$action = $_GET['action'] ?? $input['action'] ?? '';

error_log("AdminController action received: " . $action); // Debug logging
error_log("AdminController input: " . print_r($input, true)); // Debug logging

$response = ['success' => false, 'message' => 'Invalid action'];

try {
    switch ($action) {
        case 'get_all_users':
            $users = $userModel->getAllUsers();
            $response = ['success' => true, 'users' => $users];
            break;

        case 'get_deactivated_users':
            try {
                // Check if method exists
                if (!method_exists($userModel, 'getAllDeactivatedUsers')) {
                    error_log('Method getAllDeactivatedUsers not found in UserModel');
                    $response = ['success' => false, 'message' => 'Method not available'];
                    break;
                }

                $users = $userModel->getAllDeactivatedUsers();
                $response = ['success' => true, 'users' => $users];
            } catch (Exception $e) {
                error_log('Error getting deactivated users: ' . $e->getMessage());
                error_log('Stack trace: ' . $e->getTraceAsString());
                $response = ['success' => false, 'message' => 'Failed to load deactivated users: ' . $e->getMessage()];
            }
            break;

        case 'reactivate_user':
            error_log('Reactivate user called with email: ' . ($input['email'] ?? 'none')); // Debug
            if (empty($input['email'])) {
                $response = ['success' => false, 'message' => 'Email is required for reactivation'];
                break;
            }

            try {
                // First check if the email exists in deactivated_users
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM deactivated_users WHERE email = ?");
                $stmt->execute([$input['email']]);
                $exists = $stmt->fetchColumn() > 0;

                if (!$exists) {
                    $response = ['success' => false, 'message' => 'No deactivated account found with this email'];
                    break;
                }

                // Check if email already exists in active users (to prevent duplicates)
                if ($userModel->getByEmail($input['email'])) {
                    $response = ['success' => false, 'message' => 'This email is already used by an active user'];
                    break;
                }

                // Start transaction
                $pdo->beginTransaction();

                // 1. Get user data from deactivated_users table
                $stmt = $pdo->prepare("SELECT * FROM deactivated_users WHERE email = ?");
                $stmt->execute([$input['email']]);
                $userData = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$userData) {
                    $pdo->rollBack();
                    $response = ['success' => false, 'message' => 'Failed to retrieve deactivated user data'];
                    break;
                }

                // 2. Insert back into users table
                $stmt = $pdo->prepare("
                    INSERT INTO users 
                    (name, email, password, role, phone, address, bio, avatar, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $result = $stmt->execute([
                    $userData['name'],
                    $userData['email'],
                    $userData['password'] ?? password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                    $userData['role'],
                    $userData['phone'] ?? null,
                    $userData['address'] ?? null,
                    $userData['bio'] ?? null,
                    $userData['avatar'] ?? null,
                    $userData['created_at'] ?? date('Y-m-d H:i:s')
                ]);

                if (!$result) {
                    $pdo->rollBack();
                    $response = ['success' => false, 'message' => 'Failed to restore user account'];
                    break;
                }

                $newUserId = $pdo->lastInsertId();

                // 3. Delete from deactivated_users table
                $stmt = $pdo->prepare("DELETE FROM deactivated_users WHERE email = ?");
                $deleteResult = $stmt->execute([$input['email']]);

                if (!$deleteResult) {
                    $pdo->rollBack();
                    $response = ['success' => false, 'message' => 'Failed to remove from deactivated records'];
                    break;
                }

                // Commit transaction
                $pdo->commit();

                $response = [
                    'success' => true,
                    'message' => 'User account reactivated successfully',
                    'user_id' => $newUserId
                ];

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Error reactivating user: ' . $e->getMessage());
                $response = ['success' => false, 'message' => 'Failed to reactivate user: ' . $e->getMessage()];
            }
            break;

        case 'add_user':
            if (empty($input['name']) || empty($input['email']) || empty($input['role']) || empty($input['password'])) {
                $response = ['success' => false, 'message' => 'Name, email, role, and password are required'];
                break;
            }

            if ($userModel->getByEmail($input['email'])) {
                $response = ['success' => false, 'message' => 'Email already exists'];
                break;
            }

            try {
                $userModel->create(
                    $input['name'],
                    $input['email'],
                    $input['password'], // plain password, hashed in create()
                    $input['role']
                );

                if ($input['role'] === 'entreprise') {
                    $newUserId = $userModel->getId();
                    // Use the user's name as the company name initially
                    EntrepriseModel::createProfile($newUserId, $input['name']);
                }

                $response = ['success' => true, 'message' => 'User added successfully'];
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => $e->getMessage()];
            }
            break;

        case 'update_user':
            if (!isset($input['user_id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['role'])) {
                $response = ['success' => false, 'message' => 'User ID, name, email, and role are required'];
                break;
            }

            $userData = [
                'id' => $input['user_id'],
                'name' => $input['name'],
                'email' => $input['email'],
                'role' => $input['role']
            ];

            if (!empty($input['password'])) {
                $userData['password'] = $input['password']; // pass plain password, will be hashed in update()
            }

            try {
                $userModel->update($userData);
                $response = ['success' => true, 'message' => 'User updated successfully'];
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => $e->getMessage()];
            }
            break;

        default:
            $response = ['success' => false, 'message' => 'Unknown action: ' . $action];
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Server error: ' . $e->getMessage()];
    error_log("AdminController general error: " . $e->getMessage());
}

echo json_encode($response);
?>