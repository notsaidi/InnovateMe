<?php
// Start session
session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ideas_feed.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link rel="stylesheet" href="templatemo-graph-pagee.css">
</head>

<body>
    <div class="auth-container">
        <div class="form-container">

            <!-- Login Form -->
            <div class="form-wrapper active" id="login-form">
                <h2>Login</h2>
                <form id="loginForm">
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="text" id="login-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" required>
                    </div>

                    <button type="submit" class="btn">Login</button>
                </form>
                <p><a href="#" id="show-forgot-password" style="font-size: 14px; color: #4CAF50;">Forgot Password?</a>
                </p>
                <p>Don't have an account? <a href="#" id="show-signup">Sign Up</a></p>
            </div>

            <!-- Forgot Password Form -->
            <div class="form-wrapper" id="forgot-password-form">
                <h2>Forgot Password</h2>
                <p style="margin-bottom: 20px; color: #666;">Enter your email address and we'll send you a link to reset
                    your password.</p>
                <form id="forgotPasswordForm">
                    <div class="form-group">
                        <label for="forgot-email">Email</label>
                        <input type="email" id="forgot-email" name="email" required>
                    </div>
                    <button type="submit" class="btn">Send Reset Link</button>
                </form>
                <p><a href="#" id="back-to-login">Back to Login</a></p>
            </div>

            <!-- Signup Form -->
            <div class="form-wrapper" id="signup-form">
                <h2>Sign Up</h2>
                <form id="signupForm">
                    <div class="form-group">
                        <label for="signup-name">Full Name</label>
                        <input type="text" id="signup-name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-email">Email</label>
                        <input type="email" id="signup-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-password">Password</label>
                        <input type="password" id="signup-password" name="password" required minlength="8">
                        <div id="password-strength" class="password-strength"></div>

                        <div id="password-requirements" class="password-requirements">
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
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password" name="confirm_password" required>
                    </div>
                    <div class="form-group">
                        <label for="signup-role">Role</label>
                        <select id="signup-role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="entreprise">Entreprise</option>
                        </select>
                    </div>

                    <button type="submit" class="btn">Sign Up</button>
                </form>
                <p>Already have an account? <a href="#" id="show-login">Login</a></p>
            </div>

        </div>

        <div id="message" class="message"></div>
    </div>

    <script src="js/auth.js?v=<?php echo time(); ?>"></script>
</body>

</html>