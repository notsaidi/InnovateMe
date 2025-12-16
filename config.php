<?php
// Email Configuration for Gmail SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls'); // Use 'tls' for port 587, 'ssl' for port 465
define('SMTP_USERNAME', 'dkhileya5@gmail.com'); // Your Gmail address
define('SMTP_PASSWORD', 'mnsnsbkcaamegogm'); // Your Gmail App Password
define('FROM_EMAIL', 'dkhileya5@gmail.com'); // Sender email (usually same as SMTP_USERNAME)
define('FROM_NAME', 'User Management System'); // Sender name
define('APP_URL', 'http://localhost/InnovateMe'); // Change this to your actual domain
define('APP_DEBUG', true); // Set to false in production to hide detailed error messages

class config
{
    private static $pdo = null;

    public static function getConnexion()
    {
        if (!isset(self::$pdo)) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=localhost;dbname=innovateme',
                    'root',
                    '',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (Exception $e) {
                die('Erreur: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}

// Check if an admin already exists and create one if not
try {
    $pdo = config::getConnexion();

    // Check if an admin already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] == 0) {
        // No admin exists yet -> create default admin
        $defaultAdminName = 'Admin';
        $defaultAdminEmail = 'admin@example.com';
        $defaultAdminPassword = password_hash('admin123', PASSWORD_DEFAULT); // Default password

        $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $insertStmt->execute([$defaultAdminName, $defaultAdminEmail, $defaultAdminPassword, 'admin']);

        // Only echo if running from command line
        if (php_sapi_name() === 'cli') {
            echo "Default admin created: $defaultAdminEmail / admin123\n";
        }
    }
} catch (Exception $e) {
    // Silently fail or log in production context to avoid breaking page load if DB issue
    // But since config::getConnexion() dies on error, this might not be reached for connection errors.
    // We'll log just in case.
    error_log("Admin creation check failed: " . $e->getMessage());
}
