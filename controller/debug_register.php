<?php
// Define constants to prevent MailService warnings
if (!defined('SMTP_HOST'))
    define('SMTP_HOST', 'localhost');
if (!defined('SMTP_PORT'))
    define('SMTP_PORT', 587);
if (!defined('SMTP_SECURE'))
    define('SMTP_SECURE', 'tls');
if (!defined('SMTP_USERNAME'))
    define('SMTP_USERNAME', 'user');
if (!defined('SMTP_PASSWORD'))
    define('SMTP_PASSWORD', 'pass');
if (!defined('FROM_EMAIL'))
    define('FROM_EMAIL', 'test@test.com');
if (!defined('FROM_NAME'))
    define('FROM_NAME', 'Test');
if (!defined('APP_URL'))
    define('APP_URL', 'http://localhost');

require_once '../config.php';
require_once '../model/UserModel.php';
require_once '../model/MailService.php';
require_once 'AuthController.php';

try {
    $pdo = config::getConnexion();
    echo "DB Connected.\n";

    $email = 'test' . time() . '@example.com';

    $user = new UserModel($pdo);
    $user->setName("Debug User");
    $user->setEmail($email);
    $user->setPassword("Password123");
    $user->setRole("user");

    $controller = new AuthController();
    $result = $controller->register($pdo, $user);

    echo "Result: " . json_encode($result);

} catch (Throwable $e) {
    echo "FATAL ERROR: " . $e->getMessage();
}
?>