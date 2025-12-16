<?php
/**
 * Email Configuration Test Script
 * 
 * This script helps you test your email configuration.
 * Run this file in your browser to test if emails can be sent.
 * 
 * Usage: http://localhost/mvc_project2/models/test_email.php?email=your-email@example.com
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/MailService.php';

// Get test email from URL parameter
$test_email = $_GET['email'] ?? '';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Configuration Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0; }
        .error { color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 5px; margin: 10px 0; }
        .config { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        input[type="email"] { padding: 8px; width: 300px; margin: 10px 0; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #45a049; }
    </style>
</head>
<body>
    <h1>Email Configuration Test</h1>
    
    <?php
    // Display current configuration
    echo '<div class="config">';
    echo '<h3>Current Configuration:</h3>';
    echo '<strong>SMTP Host:</strong> ' . SMTP_HOST . '<br>';
    echo '<strong>SMTP Port:</strong> ' . SMTP_PORT . '<br>';
    echo '<strong>SMTP Secure:</strong> ' . SMTP_SECURE . '<br>';
    echo '<strong>SMTP Username:</strong> ' . (SMTP_USERNAME === 'your-email@gmail.com' ? '<span style="color:red;">NOT CONFIGURED</span>' : SMTP_USERNAME) . '<br>';
    echo '<strong>SMTP Password:</strong> ' . (SMTP_PASSWORD === 'your-app-password' ? '<span style="color:red;">NOT CONFIGURED</span>' : '***configured***') . '<br>';
    echo '<strong>From Email:</strong> ' . FROM_EMAIL . '<br>';
    echo '<strong>App URL:</strong> ' . APP_URL . '<br>';
    echo '</div>';

    // Check if configuration is set
    if (SMTP_USERNAME === 'your-email@gmail.com' || SMTP_PASSWORD === 'your-app-password') {
        echo '<div class="error">';
        echo '<strong>⚠️ Configuration Not Set!</strong><br>';
        echo 'Please update the email settings in <code>config.php</code> before testing.';
        echo '</div>';
    } else {
        // Test form
        if (!$test_email) {
            echo '<div class="info">';
            echo '<h3>Test Email Sending</h3>';
            echo '<p>Enter your email address below to receive a test email:</p>';
            echo '<form method="GET">';
            echo '<input type="email" name="email" placeholder="your-email@example.com" required>';
            echo '<button type="submit">Send Test Email</button>';
            echo '</form>';
            echo '</div>';
        } else {
            // Send test email
            echo '<div class="info">';
            echo '<h3>Sending Test Email...</h3>';
            echo '<p>Sending to: <strong>' . htmlspecialchars($test_email) . '</strong></p>';
            echo '</div>';

            try {
                $mailService = new MailService();
                
                // Generate a test token
                $test_token = bin2hex(random_bytes(16));
                $test_link = APP_URL . "/views/reset_password.php?token=" . $test_token;
                
                // Create a simple test message
                $subject = "Test Email from User Management System";
                $message = "
                <html>
                <body>
                    <h2>Test Email</h2>
                    <p>If you received this email, your email configuration is working correctly!</p>
                    <p><strong>Test Token:</strong> " . $test_token . "</p>
                    <p><strong>Test Link:</strong> <a href='" . $test_link . "'>" . $test_link . "</a></p>
                    <p>This is just a test. You can ignore this email.</p>
                </body>
                </html>
                ";

                // Try to send email
                $result = $mailService->sendPasswordResetEmail($test_email, 'Test User', $test_token);
                
                if ($result['success']) {
                    echo '<div class="success">';
                    echo '<strong>✅ Success!</strong><br>';
                    echo 'Test email sent successfully to ' . htmlspecialchars($test_email) . '<br>';
                    echo 'Please check your inbox (and spam folder) for the test email.';
                    echo '</div>';
                } else {
                    echo '<div class="error">';
                    echo '<strong>❌ Failed to Send Email</strong><br>';
                    echo 'Error: ' . htmlspecialchars($result['message']) . '<br><br>';
                    echo '<strong>Common Issues:</strong><br>';
                    echo '1. Gmail App Password might be incorrect<br>';
                    echo '2. 2-Step Verification might not be enabled<br>';
                    echo '3. SMTP settings might be wrong<br>';
                    echo '4. Firewall might be blocking the connection<br>';
                    echo '5. Check PHP error logs for more details';
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<div class="error">';
                echo '<strong>❌ Error:</strong><br>';
                echo htmlspecialchars($e->getMessage());
                echo '</div>';
            }
        }
    }
    ?>

    <div style="margin-top: 30px; padding: 15px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 5px;">
        <h3>📝 Quick Setup Guide:</h3>
        <ol>
            <li><strong>For Gmail:</strong>
                <ul>
                    <li>Enable 2-Step Verification: <a href="https://myaccount.google.com/security" target="_blank">Google Account Security</a></li>
                    <li>Get App Password: <a href="https://myaccount.google.com/apppasswords" target="_blank">Direct Link to App Passwords</a></li>
                    <li>Update <code>config.php</code> with your Gmail and App Password</li>
                </ul>
            </li>
            <li><strong>Alternative:</strong> Use Outlook, Yahoo, or another email service (see PASSWORD_RESET_SETUP.md)</li>
            <li><strong>For Local Testing:</strong> You might need to configure sendmail or use a local mail server</li>
        </ol>
    </div>

    <p style="margin-top: 20px;">
        <a href="../views/index.php">← Back to Login</a>
    </p>
</body>
</html>

