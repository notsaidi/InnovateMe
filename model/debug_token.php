<?php
/**
 * Debug Token Script
 * Use this to check if a token exists in the database
 * 
 * Usage: http://localhost/mvc_project2/models/debug_token.php?token=YOUR_TOKEN_HERE
 */

require_once __DIR__ . '/../config.php';

$token = $_GET['token'] ?? '';

if (!$token) {
    die("Please provide a token: ?token=YOUR_TOKEN_HERE");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Token Debug</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .info { background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Token Debug Information</h1>
    
    <div class="info">
        <strong>Token from URL:</strong> <?php echo htmlspecialchars($token); ?><br>
        <strong>Token Length:</strong> <?php echo strlen($token); ?> characters<br>
        <strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?>
    </div>

    <?php
    try {
        // Check if table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'password_reset_tokens'");
        $tableExists = $stmt->rowCount() > 0;
        
        if (!$tableExists) {
            echo '<div class="error">';
            echo '<strong>Error:</strong> The password_reset_tokens table does not exist!<br>';
            echo 'The table should be created automatically when you request a password reset.';
            echo '</div>';
        } else {
            // Get all tokens matching this token
            $stmt = $pdo->prepare("SELECT * FROM password_reset_tokens WHERE token = ?");
            $stmt->execute([$token]);
            $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($tokenData) {
                echo '<div class="success">';
                echo '<strong>✓ Token Found in Database!</strong><br><br>';
                echo '</div>';
                
                echo '<table>';
                echo '<tr><th>Field</th><th>Value</th></tr>';
                foreach ($tokenData as $key => $value) {
                    echo '<tr>';
                    echo '<td><strong>' . htmlspecialchars($key) . '</strong></td>';
                    echo '<td>' . htmlspecialchars($value ?? 'NULL') . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                
                // Check status
                $isUsed = $tokenData['used'] == 1;
                $isExpired = strtotime($tokenData['expires_at']) <= time();
                $expiresAt = strtotime($tokenData['expires_at']);
                $currentTime = time();
                
                echo '<div class="info">';
                echo '<h3>Token Status:</h3>';
                echo '<strong>Used:</strong> ' . ($isUsed ? 'Yes ❌' : 'No ✓') . '<br>';
                echo '<strong>Expired:</strong> ' . ($isExpired ? 'Yes ❌' : 'No ✓') . '<br>';
                echo '<strong>Expires At:</strong> ' . $tokenData['expires_at'] . '<br>';
                echo '<strong>Time Remaining:</strong> ' . ($isExpired ? 'Expired' : gmdate("H:i:s", $expiresAt - $currentTime)) . '<br>';
                echo '</div>';
                
                // Check if user exists
                $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
                $stmt->execute([$tokenData['user_id']]);
                $userData = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($userData) {
                    echo '<div class="success">';
                    echo '<h3>User Information:</h3>';
                    echo '<strong>User ID:</strong> ' . $userData['id'] . '<br>';
                    echo '<strong>Name:</strong> ' . htmlspecialchars($userData['name']) . '<br>';
                    echo '<strong>Email:</strong> ' . htmlspecialchars($userData['email']) . '<br>';
                    echo '</div>';
                } else {
                    echo '<div class="error">';
                    echo '<strong>⚠ Warning:</strong> User with ID ' . $tokenData['user_id'] . ' not found!';
                    echo '</div>';
                }
                
                // Check if token is valid for reset
                if ($isUsed) {
                    echo '<div class="error">';
                    echo '<strong>❌ Token Status:</strong> This token has already been used.';
                    echo '</div>';
                } elseif ($isExpired) {
                    echo '<div class="error">';
                    echo '<strong>❌ Token Status:</strong> This token has expired.';
                    echo '</div>';
                } else {
                    echo '<div class="success">';
                    echo '<strong>✓ Token Status:</strong> This token is valid and can be used to reset the password.';
                    echo '</div>';
                }
            } else {
                echo '<div class="error">';
                echo '<strong>❌ Token Not Found</strong><br><br>';
                echo 'The token does not exist in the database. Possible reasons:<br>';
                echo '1. The token was never created<br>';
                echo '2. The token was deleted<br>';
                echo '3. The token value in the URL is incorrect<br>';
                echo '</div>';
                
                // Show all recent tokens for debugging
                $stmt = $pdo->query("SELECT token, email, expires_at, used, created_at FROM password_reset_tokens ORDER BY created_at DESC LIMIT 5");
                $recentTokens = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($recentTokens) {
                    echo '<div class="info">';
                    echo '<h3>Recent Tokens (Last 5):</h3>';
                    echo '<table>';
                    echo '<tr><th>Token (first 20 chars)</th><th>Email</th><th>Expires</th><th>Used</th><th>Created</th></tr>';
                    foreach ($recentTokens as $rt) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars(substr($rt['token'], 0, 20)) . '...</td>';
                        echo '<td>' . htmlspecialchars($rt['email']) . '</td>';
                        echo '<td>' . $rt['expires_at'] . '</td>';
                        echo '<td>' . ($rt['used'] ? 'Yes' : 'No') . '</td>';
                        echo '<td>' . $rt['created_at'] . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                    echo '</div>';
                }
            }
        }
    } catch (Exception $e) {
        echo '<div class="error">';
        echo '<strong>Error:</strong> ' . htmlspecialchars($e->getMessage());
        echo '</div>';
    }
    ?>
    
    <p style="margin-top: 30px;">
        <a href="../views/index.php">← Back to Login</a>
    </p>
</body>
</html>

