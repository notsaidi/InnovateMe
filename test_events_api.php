<?php
// Test script to check if the events API is working
require_once("config.php");

$db = config::getConnexion();

// Check if events table exists and has data
try {
    $stmt = $db->query("SELECT * FROM events");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Database Connection Test</h2>";
    echo "<p>Connection: <strong style='color:green'>SUCCESS</strong></p>";
    echo "<p>Number of events in database: <strong>" . count($events) . "</strong></p>";

    if (count($events) > 0) {
        echo "<h3>Events in database:</h3>";
        echo "<pre>";
        print_r($events);
        echo "</pre>";
    } else {
        echo "<p style='color:orange'>No events found in database. You may need to add some events first.</p>";
    }

    // Test the API endpoint
    echo "<hr><h2>API Endpoint Test</h2>";
    echo "<p>Testing: <code>controller/eventControllerd.php?action=read</code></p>";

    // Simulate the API call
    $apiUrl = "http://localhost/InnovateMe/controller/eventControllerd.php?action=read";
    $response = @file_get_contents($apiUrl);

    if ($response !== false) {
        echo "<p>API Response: <strong style='color:green'>SUCCESS</strong></p>";
        echo "<pre>";
        echo htmlspecialchars($response);
        echo "</pre>";
    } else {
        echo "<p style='color:red'>API call failed. Check if XAMPP is running and the path is correct.</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color:red'>Database Error: " . $e->getMessage() . "</p>";
}
?>