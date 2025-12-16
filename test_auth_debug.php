<?php
// Test script to simulate AuthController behavior
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Starting test...\n";

try {
    require_once 'c:/xampp/htdocs/InnovateMe/controller/AuthController.php';
    echo "AuthController loaded successfully.\n";
} catch (Throwable $e) {
    echo "Error loading AuthController: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit;
}

try {
    // Mock database connection
    require_once 'c:/xampp/htdocs/InnovateMe/config.php';
    $pdo = config::getConnexion();
    echo "Database connected successfully.\n";

    // Mock input
    $controller = new AuthController();
    echo "Controller instantiated.\n";

    // Test logic here if needed, but loading successful means syntax is likely ok

} catch (Throwable $e) {
    echo "Runtime Error: " . $e->getMessage() . "\n";
}
?>