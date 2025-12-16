<?php
// Prevent output buffering issues
if (ob_get_level()) {
    ob_clean();
}

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Get token from URL and decode it
$token = isset($_GET['token']) ? urldecode($_GET['token']) : '';

if (!$token) {
    $error = 'Invalid reset link. Please request a new password reset.';
} else {
    // Suppress any output from config.php
    ob_start();
    require_once '../config.php';
    ob_end_clean();

    try {
        // Check if table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'password_reset_tokens'");
        $tableExists = $stmt->rowCount() > 0;

        if ($tableExists) {
            // Check if token is valid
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
                        $error = 'This reset link has already been used. Please request a new one.';
                    } elseif (strtotime($checkToken['expires_at']) <= time()) {
                        $error = 'This reset link has expired. Please request a new one.';
                    } else {
                        $error = 'Invalid reset token.';
                    }
                } else {
                    $error = 'Invalid reset link. Please request a new password reset.';
                }
            }
        } else {
            $error = 'Password reset system not initialized. Please contact support.';
        }
    } catch (Exception $e) {
        error_log('Reset Password Page Error: ' . $e->getMessage());
        $error = 'An error occurred. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - User Management System</title>
    <link rel="stylesheet" href="templatemo-graph-pagee.css">
</head>

<body>
    <div class="auth-container">
        <div class="form-container">
            <div class="form-wrapper active" id="reset-password-form">
                <h2>Reset Password</h2>

                <?php if (isset($error)): ?>
                    <div id="message" class="message" style="display: block; color: red;">
                        <?php echo htmlspecialchars($error); ?></div>
                    <p style="margin-top: 20px;"><a href="indexe.php">Back to Login</a></p>
                <?php else: ?>
                    <p style="margin-bottom: 20px; color: #a0a0a0; text-align: center;">Enter your new password below.</p>
                    <form id="resetPasswordForm">
                        <input type="hidden" id="reset-token" value="<?php echo htmlspecialchars($token); ?>">
                        <div class="form-group">
                            <label for="reset-password">New Password</label>
                            <input type="password" id="reset-password" name="new_password" required minlength="8"
                                placeholder="Enter new password">
                            <div id="password-strength" class="password-strength"></div>
                            <div id="password-requirements" class="password-requirements" style="display:none;">
                                <strong>Password must contain:</strong>
                                <ul>
                                    <li id="req-length" class="requirement-unmet">At least 8 characters</li>
                                    <li id="req-uppercase" class="requirement-unmet">One uppercase letter</li>
                                    <li id="req-lowercase" class="requirement-unmet">One lowercase letter</li>
                                    <li id="req-number" class="requirement-unmet">One number</li>
                                    <li id="req-special" class="requirement-unmet">One special character</li>
                                </ul>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm-reset-password">Confirm New Password</label>
                            <input type="password" id="confirm-reset-password" name="confirm_password" required
                                placeholder="Confirm new password">
                        </div>
                        <button type="submit" class="btn">Reset Password</button>
                    </form>
                    <p style="margin-top: 20px;"><a href="indexe.php">Back to Login</a></p>
                <?php endif; ?>
            </div>
        </div>
        <div id="message" class="message"></div>
    </div>

    <script src="js/reset_password.js"></script>
</body>

</html>