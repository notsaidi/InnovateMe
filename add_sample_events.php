<?php
// Script to add sample events to the database
require_once("config.php");

$db = config::getConnexion();

// Sample events data
$sampleEvents = [
    [
        'title' => 'Tech Innovation Summit 2024',
        'date' => '2024-03-15',
        'location' => 'Silicon Valley Convention Center',
        'img' => 'https://image.pollinations.ai/prompt/modern%20tech%20conference%20with%20innovation%20displays',
        'description' => 'Join industry leaders and innovators for a day of cutting-edge technology discussions and networking.',
        'type' => 'Conference'
    ],
    [
        'title' => 'Startup Pitch Competition',
        'date' => '2024-04-20',
        'location' => 'Innovation Hub, Downtown',
        'img' => 'https://image.pollinations.ai/prompt/startup%20entrepreneurs%20pitching%20ideas%20to%20investors',
        'description' => 'Watch promising startups pitch their innovative ideas to top venture capitalists and angel investors.',
        'type' => 'Competition'
    ],
    [
        'title' => 'AI & Machine Learning Workshop',
        'date' => '2024-05-10',
        'location' => 'Tech University Campus',
        'img' => 'https://image.pollinations.ai/prompt/artificial%20intelligence%20workshop%20with%20computers%20and%20students',
        'description' => 'Hands-on workshop covering the latest developments in AI and machine learning technologies.',
        'type' => 'Workshop'
    ],
    [
        'title' => 'Green Energy Innovation Expo',
        'date' => '2024-06-05',
        'location' => 'Eco Center',
        'img' => 'https://image.pollinations.ai/prompt/renewable%20energy%20expo%20with%20solar%20panels%20and%20wind%20turbines',
        'description' => 'Explore the latest innovations in sustainable and renewable energy solutions.',
        'type' => 'Expo'
    ],
    [
        'title' => 'Digital Marketing Masterclass',
        'date' => '2024-07-12',
        'location' => 'Business District Conference Room',
        'img' => 'https://image.pollinations.ai/prompt/digital%20marketing%20presentation%20with%20social%20media%20graphics',
        'description' => 'Learn advanced digital marketing strategies from industry experts.',
        'type' => 'Masterclass'
    ]
];

try {
    $sql = "INSERT INTO events (title, date, location, img, description, type) 
            VALUES (:title, :date, :location, :img, :description, :type)";

    $stmt = $db->prepare($sql);

    $count = 0;
    foreach ($sampleEvents as $event) {
        if ($stmt->execute($event)) {
            $count++;
            echo "✓ Added: " . $event['title'] . "<br>";
        }
    }

    echo "<hr>";
    echo "<h2 style='color:green'>Success!</h2>";
    echo "<p>Added <strong>$count</strong> sample events to the database.</p>";
    echo "<p><a href='view/readEvents.php' style='padding:10px 20px; background:#10b981; color:white; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>View Events Page</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>