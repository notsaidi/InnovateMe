<?php
require_once "config.php";

$db = config::getConnexion();

try {
    // Check if column exists
    $check = $db->query("SHOW COLUMNS FROM events LIKE 'type'");
    if($check->rowCount() == 0) {
        $sql = "ALTER TABLE events ADD COLUMN type VARCHAR(50) DEFAULT 'Other'";
        $db->exec($sql);
        echo "Column 'type' added successfully.\n";
    } else {
        echo "Column 'type' already exists.\n";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
