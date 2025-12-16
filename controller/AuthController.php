<?php
header('Content-Type: application/json');
session_start();

require_once '../config.php';
require_once '../model/UserModel.php';
require_once '../model/MailService.php';
require_once '../model/EntrepriseModel.php';

class AuthController
{

    /**
     * Register a new user.
     */
    public function register($pdo, UserModel $user)
    {
        if (!$user->getName() || !$user->getEmail() || !$user->getPassword()) {
            return ['success' => false, 'message' => 'Missing fields'];
        }

        // Use UserModel to check if email exists
        $userModel = new UserModel($pdo);
        if ($userModel->getByEmail($user->getEmail())) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        // Use UserModel's create method which handles password hashing
        $result = $userModel->create($user->getName(), $user->getEmail(), $user->getPassword(), $user->getRole());

        if (!$result) {
            return ['success' => false, 'message' => 'Failed to create user'];
        }

        // Check if role is entreprise and create profile
        if ($user->getRole() === 'entreprise') {
            $newUserId = $userModel->getId();
            // Use user's name as initial company name
            EntrepriseModel::createProfile($newUserId, $user->getName());
        }

        return ['success' => true, 'message' => 'User registered'];
    }

    /**
     * Login user and create session.
     */
    public function login($pdo, $email, $password)
    {
        if (!$email || !$password) {
            return ['success' => false, 'message' => 'Missing credentials'];
        }

        $userModel = new UserModel($pdo);
        $userData = $userModel->getByEmail($email);

        if ($userData) {
            // User exists in active users, check password
            if (!password_verify($password, $userData['password'])) {
                return ['success' => false, 'message' => 'Invalid credentials'];
            }

            // Create session
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['user_email'] = $userData['email'];
            $_SESSION['user_name'] = $userData['name'];
            $_SESSION['user_role'] = $userData['role'];

            $redirect = '';
            if ($userData['role'] === 'admin') {
                $redirect = 'views/admin_dashboard.php';
            } elseif ($userData['role'] === 'entreprise') {
                $redirect = 'views/entreprise_dashboard.php';
            } else {
                $redirect = 'views/dashboard.php';
            }

            return [
                'success' => true,
                'message' => 'Login successful',
                'redirect' => $redirect,
                'user' => [
                    'id' => $userData['id'],
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'role' => $userData['role']
                ]
            ];
        } else {
            // Check if the email exists in deactivated_users
            $stmt = $pdo->prepare("SELECT * FROM deactivated_users WHERE email = ?");
            $stmt->execute([$email]);
            $deactivatedUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($deactivatedUser) {
                return [
                    'success' => false,
                    'message' => 'The user deactivated his account. Please contact the admin.'
                ];
            }

            // Otherwise, invalid credentials
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
    }


    /**
     * Return current authenticated user.
     */
    public function me($pdo)
    {
        if (empty($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Not authenticated'];
        }

        $userModel = new UserModel($pdo);
        $userData = $userModel->getById($_SESSION['user_id']);

        if (!$userData) {
            return ['success' => false, 'message' => 'User not found'];
        }

        return [
            'success' => true,
            'user' => [
                'id' => $userData['id'],
                'name' => $userData['name'],
                'email' => $userData['email'],
                'role' => $userData['role']
            ]
        ];
    }

    public function deactivateAccount($pdo, $user_id, $reason = null)
    {
        if (!$user_id) {
            return ['success' => false, 'message' => 'user_id required'];
        }

        try {
            // Start transaction
            $pdo->beginTransaction();

            // 1. Get user data from users table
            $userModel = new UserModel($pdo);
            $userData = $userModel->getById($user_id);

            if (!$userData) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'User not found'];
            }

            // 2. Check if user is already deactivated
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM deactivated_users WHERE user_id = ? OR email = ?");
            $checkStmt->execute([$user_id, $userData['email']]);
            $alreadyDeactivated = $checkStmt->fetchColumn() > 0;

            if ($alreadyDeactivated) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Account already deactivated'];
            }

            // 3. Insert into deactivated_users table WITH PASSWORD
            $stmt = $pdo->prepare("
                INSERT INTO deactivated_users 
                (user_id, name, email, password, role, reason, avatar, bio, phone, address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $userData['id'],
                $userData['name'],
                $userData['email'],
                $userData['password'], // ADDED: Password column
                $userData['role'],
                $reason ?? 'User initiated deactivation',
                $userData['avatar'] ?? null,
                $userData['bio'] ?? null,
                $userData['phone'] ?? null,
                $userData['address'] ?? null,
                $userData['created_at'] ?? date('Y-m-d H:i:s')
            ]);

            if (!$result) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Failed to archive user data'];
            }

            // 4. Delete from users table
            $deleteResult = $userModel->delete($user_id);

            if (!$deleteResult) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Failed to remove user from active users'];
            }

            // Commit transaction
            $pdo->commit();

            // Clear session if deactivating currently authenticated user
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id) {
                $_SESSION = [];
                session_destroy();
            }

            return ['success' => true, 'message' => 'Account deactivated successfully. You can reactivate later.'];

        } catch (Exception $e) {
            $pdo->rollBack();
            error_log('Deactivate Account Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error deactivating account: ' . $e->getMessage()];
        }
    }

    public function reactivateAccount($pdo, $email)
    {
        try {
            // Start transaction
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT * FROM deactivated_users WHERE email = ?");
            $stmt->execute([$email]);
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$userData) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'No deactivated account found with this email'];
            }

            // 2. Insert back into users table WITH ORIGINAL PASSWORD
            $stmt = $pdo->prepare("
                INSERT INTO users 
                (name, email, password, role, phone, address, bio, avatar, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $result = $stmt->execute([
                $userData['name'],
                $userData['email'],
                $userData['password'], // USE ORIGINAL PASSWORD from deactivated_users
                $userData['role'],
                $userData['phone'],
                $userData['address'],
                $userData['bio'],
                $userData['avatar'],
                $userData['created_at']
            ]);

            if (!$result) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Failed to restore user account'];
            }

            $newUserId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("DELETE FROM deactivated_users WHERE email = ?");
            $deleteResult = $stmt->execute([$email]);

            if (!$deleteResult) {
                $pdo->rollBack();
                return ['success' => false, 'message' => 'Failed to clean deactivated records'];
            }

            // Commit transaction
            $pdo->commit();

            return [
                'success' => true,
                'message' => 'Account reactivated successfully.',
                'user_id' => $newUserId
            ];

        } catch (Exception $e) {
            $pdo->rollBack();
            error_log('Reactivate Account Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error reactivating account: ' . $e->getMessage()];
        }
    }

    /**
     * Forgot password - send reset email
     */
    public function forgotPassword($pdo, $email)
    {
        if (!$email) {
            return ['success' => false, 'message' => 'Email is required'];
        }

        $userModel = new UserModel($pdo);
        $userData = $userModel->getByEmail($email);

        if (!$userData) {
            // Don't reveal if email exists for security
            return ['success' => true, 'message' => 'If that email exists, a password reset link has been sent.'];
        }

        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

        try {
            // Check if password_reset_tokens table exists, if not create it
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `user_id` int(11) NOT NULL,
                  `email` varchar(255) NOT NULL,
                  `token` varchar(255) NOT NULL,
                  `expires_at` datetime NOT NULL,
                  `used` tinyint(1) DEFAULT 0,
                  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  KEY `token` (`token`),
                  KEY `email` (`email`),
                  KEY `user_id` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Invalidate any existing tokens for this user
            $stmt = $pdo->prepare("UPDATE password_reset_tokens SET used = 1 WHERE email = ? AND used = 0");
            $stmt->execute([$email]);

            // Insert new token
            $stmt = $pdo->prepare("
                INSERT INTO password_reset_tokens (user_id, email, token, expires_at) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$userData['id'], $email, $token, $expires_at]);

            // Send email
            $mailService = new MailService();
            $result = $mailService->sendPasswordResetEmail($email, $userData['name'], $token);

            if ($result['success']) {
                return ['success' => true, 'message' => 'Password reset link has been sent to your email.'];
            } else {
                // Log the error for debugging
                error_log('Email sending failed: ' . $result['message']);
                // Return user-friendly message, but include error in development
                $errorMsg = 'Failed to send email. ';
                if (defined('APP_DEBUG') && APP_DEBUG) {
                    $errorMsg .= 'Error: ' . $result['message'];
                } else {
                    $errorMsg .= 'Please check your email configuration or try again later.';
                }
                return ['success' => false, 'message' => $errorMsg];
            }
        } catch (Exception $e) {
            error_log('Forgot Password Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
        }
    }

    /**
     * Reset password using token
     */
    public function resetPassword($pdo, $token, $new_password)
    {
        if (!$token || !$new_password) {
            return ['success' => false, 'message' => 'Token and new password are required'];
        }

        if (strlen($new_password) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }

        try {
            // Get token from database (simplified query - no JOIN needed)
            $stmt = $pdo->prepare("
                SELECT * FROM password_reset_tokens 
                WHERE token = ? AND used = 0 AND expires_at > NOW()
            ");
            $stmt->execute([$token]);
            $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$tokenData) {
                // Check if token exists but is expired or used
                $stmt = $pdo->prepare("SELECT * FROM password_reset_tokens WHERE token = ?");
                $stmt->execute([$token]);
                $checkToken = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($checkToken) {
                    if ($checkToken['used'] == 1) {
                        return ['success' => false, 'message' => 'This reset link has already been used. Please request a new one.'];
                    } elseif (strtotime($checkToken['expires_at']) <= time()) {
                        return ['success' => false, 'message' => 'This reset link has expired. Please request a new one.'];
                    }
                }
                return ['success' => false, 'message' => 'Invalid or expired reset token'];
            }

            // Verify user still exists
            $userModel = new UserModel($pdo);
            $userData = $userModel->getById($tokenData['user_id']);
            if (!$userData) {
                return ['success' => false, 'message' => 'User account not found'];
            }

            // Update password
            $updated = $userModel->updatePassword($tokenData['user_id'], $new_password);

            if (!$updated) {
                return ['success' => false, 'message' => 'Failed to update password'];
            }

            // Mark token as used
            $stmt = $pdo->prepare("UPDATE password_reset_tokens SET used = 1 WHERE token = ?");
            $stmt->execute([$token]);

            return ['success' => true, 'message' => 'Password has been reset successfully. You can now login with your new password.'];
        } catch (Exception $e) {
            error_log('Reset Password Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again.'];
        }
    }

    /**
     * Verify reset token (for checking if token is valid before showing reset form)
     */
    public function verifyResetToken($pdo, $token)
    {
        if (!$token) {
            return ['success' => false, 'message' => 'Token is required'];
        }

        try {
            $stmt = $pdo->prepare("
                SELECT * FROM password_reset_tokens 
                WHERE token = ? AND used = 0 AND expires_at > NOW()
            ");
            $stmt->execute([$token]);
            $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($tokenData) {
                return ['success' => true, 'message' => 'Token is valid'];
            } else {
                return ['success' => false, 'message' => 'Invalid or expired token'];
            }
        } catch (Exception $e) {
            error_log('Verify Token Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    /**
     * Logout - clear session
     */
    public function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();

        return ['success' => true, 'message' => 'Logged out'];
    }

    /**
     * Delete account for given user_id.
     */
    public function deleteAccount($pdo, $user_id)
    {
        if (!$user_id) {
            return ['success' => false, 'message' => 'user_id required'];
        }

        $userModel = new UserModel($pdo);
        $result = $userModel->delete($user_id);

        if (!$result) {
            return ['success' => false, 'message' => 'Failed to delete account'];
        }

        // Clear session if deleting currently authenticated user
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id) {
            $_SESSION = [];
            session_destroy();
        }

        return ['success' => true, 'message' => 'Account deleted'];
    }
}

/**
 * Procedural dispatch
 */
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $_GET['action'] ?? $input['action'] ?? '';

$controller = new AuthController();
$pdo = config::getConnexion();
$response = ['success' => false, 'message' => 'Unknown action'];

try {
    switch ($action) {
        case 'register':
            $name = $input['name'] ?? '';
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';
            $role = $input['role'] ?? 'user';

            if (!$name || !$email || !$password) {
                $response = ['success' => false, 'message' => 'Missing fields'];
                break;
            }

            // Create UserModel with PDO and pass plain password (it will be hashed in the create method)
            $user = new UserModel($pdo);
            $user->setName($name)
                ->setEmail($email)
                ->setPassword($password) // Plain password - will be hashed in create()
                ->setRole($role);

            $response = $controller->register($pdo, $user);
            break;

        case 'login':
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';
            $response = $controller->login($pdo, $email, $password);
            break;

        case 'me':
            $response = $controller->me($pdo);
            break;

        case 'logout':
            $controller->logout();
            header('Location: ../view/indexe.php');
            exit;

        case 'delete_account':
            $user_id = $_SESSION['user_id'] ?? ($input['user_id'] ?? null);

            if (!$user_id) {
                $response = ['success' => false, 'message' => 'User ID required'];
                break;
            }

            $userModel = new UserModel($pdo);

            // Check if user exists
            if (!$userModel->userExists($user_id)) {
                $response = ['success' => false, 'message' => 'User not found'];
                break;
            }

            try {
                $deleted = $userModel->delete($user_id);

                if ($deleted) {
                    // Clear session if deleting self
                    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id) {
                        $_SESSION = [];
                        session_destroy();
                    }

                    $response = ['success' => true, 'message' => 'Account deleted successfully'];
                } else {
                    $response = ['success' => false, 'message' => 'Failed to delete account'];
                }
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error deleting account: ' . $e->getMessage()];
                error_log('Delete Account Error: ' . $e->getMessage());
            }
            break;

        case 'change_password':
            $current_password = $input['current_password'] ?? '';
            $new_password = $input['new_password'] ?? '';

            if (!$current_password || !$new_password) {
                $response = ['success' => false, 'message' => 'Missing fields'];
                break;
            }

            $user_id = $_SESSION['user_id'] ?? null;
            if (!$user_id) {
                $response = ['success' => false, 'message' => 'Not logged in'];
                break;
            }

            $userModel = new UserModel($pdo);
            $userData = $userModel->getById($user_id);

            if (!$userData) {
                $response = ['success' => false, 'message' => 'User not found'];
                break;
            }

            if (!password_verify($current_password, $userData['password'])) {
                $response = ['success' => false, 'message' => 'Current password is incorrect'];
                break;
            }

            $updated = $userModel->updatePassword($user_id, $new_password);

            if ($updated) {
                $response = ['success' => true, 'message' => 'Password updated successfully'];
            } else {
                $response = ['success' => false, 'message' => 'Failed to update password'];
            }
            break;
        case 'deactivate_account': // ADD THIS CASE!
            $user_id = $_SESSION['user_id'] ?? ($input['user_id'] ?? null);
            $reason = $input['reason'] ?? 'User initiated deactivation';

            if (!$user_id) {
                $response = ['success' => false, 'message' => 'User ID required'];
                break;
            }

            $userModel = new UserModel($pdo);

            // Check if user exists
            if (!$userModel->userExists($user_id)) {
                $response = ['success' => false, 'message' => 'User not found'];
                break;
            }

            try {
                $response = $controller->deactivateAccount($pdo, $user_id, $reason);
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error deactivating account: ' . $e->getMessage()];
                error_log('Deactivate Account Error: ' . $e->getMessage());
            }
            break;
        case 'reactivate_user': // ADD THIS CASE
            $email = $input['email'] ?? '';

            if (!$email) {
                $response = ['success' => false, 'message' => 'Email required'];
                break;
            }

            try {
                $response = $controller->reactivateAccount($pdo, $email);
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error reactivating account: ' . $e->getMessage()];
                error_log('Reactivate Account Error: ' . $e->getMessage());
            }
            break;

        case 'forgot_password':
            $email = $input['email'] ?? '';

            if (!$email) {
                $response = ['success' => false, 'message' => 'Email is required'];
                break;
            }

            try {
                $response = $controller->forgotPassword($pdo, $email);
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
                error_log('Forgot Password Error: ' . $e->getMessage());
            }
            break;

        case 'reset_password':
            $token = $input['token'] ?? '';
            $new_password = $input['new_password'] ?? '';

            if (!$token || !$new_password) {
                $response = ['success' => false, 'message' => 'Token and new password are required'];
                break;
            }

            try {
                $response = $controller->resetPassword($pdo, $token, $new_password);
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
                error_log('Reset Password Error: ' . $e->getMessage());
            }
            break;

        case 'verify_reset_token':
            $token = $_GET['token'] ?? ($input['token'] ?? '');

            if (!$token) {
                $response = ['success' => false, 'message' => 'Token is required'];
                break;
            }

            try {
                $response = $controller->verifyResetToken($pdo, $token);
            } catch (Exception $e) {
                $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
                error_log('Verify Token Error: ' . $e->getMessage());
            }
            break;

        default:
            $response = ['success' => false, 'message' => 'Unknown action'];
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Server error: ' . $e->getMessage()];
    // Log the error for debugging
    error_log("AuthController Error: " . $e->getMessage());
}

echo json_encode($response);
?>