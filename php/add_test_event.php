<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ajouter un nouvel événement de test
    $testDate = date('Y-m-d', strtotime('+' . rand(1, 30) . ' days'));
    $testEvents = [
        ['title' => 'Réunion urgente', 'description' => 'Réunion d\'urgence avec la direction', 'type' => 'meeting'],
        ['title' => 'Formation Excel', 'description' => 'Formation avancée Excel', 'type' => 'training'],
        ['title' => 'Échéance rapport', 'description' => 'Remise du rapport mensuel', 'type' => 'deadline'],
        ['title' => 'Congé exceptionnel', 'description' => 'Jour de congé exceptionnel', 'type' => 'holiday'],
        ['title' => 'Entretien candidat', 'description' => 'Entretien avec nouveau candidat', 'type' => 'meeting']
    ];
    
    $randomEvent = $testEvents[array_rand($testEvents)];
    
    $stmt = $pdo->prepare("
        INSERT INTO calendar_events (event_date, title, description, event_type, created_by) 
        VALUES (:event_date, :title, :description, :event_type, :created_by)
    ");
    
    $result = $stmt->execute([
        'event_date' => $testDate,
        'title' => $randomEvent['title'],
        'description' => $randomEvent['description'],
        'event_type' => $randomEvent['type'],
        'created_by' => 'system_test'
    ]);

    if ($result) {
        $newEventId = $pdo->lastInsertId();
        echo json_encode([
            'success' => true,
            'message' => 'Événement de test ajouté avec succès',
            'event' => [
                'id' => $newEventId,
                'date' => $testDate,
                'title' => $randomEvent['title'],
                'description' => $randomEvent['description'],
                'type' => $randomEvent['type']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout']);
    }

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
