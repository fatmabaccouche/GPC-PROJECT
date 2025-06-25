<?php
header('Content-Type: application/json');
require_once('../php/db_connect.php');

$events = [];

// 1. Jours fériés fixes
$feries = [
  "2025-01-01" => "Nouvel An",
  "2025-03-20" => "Fête de l'Indépendance",
  "2025-04-09" => "Fête des Martyrs",
  "2025-05-01" => "Fête du Travail",
  "2025-07-25" => "Fête de la République",
  "2025-08-13" => "Fête de la Femme",
  "2025-10-15" => "Fête de l'Évacuation",
  "2025-12-17" => "Révolution"
];
foreach ($feries as $date => $titre) {
  $events[] = ['date' => $date, 'type' => 'holiday', 'title' => $titre];
}

// 2. Formations : chaque jour de formation entre date_debut et date_fin
$stmt = $pdo->query("SELECT titre, date_debut, date_fin FROM formations");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $start = new DateTime($row['date_debut']);
  $end = new DateTime($row['date_fin']);
  $title = "Formation : " . $row['titre'];

  while ($start <= $end) {
    $dateStr = $start->format("Y-m-d");
    $events[] = ['date' => $dateStr, 'type' => 'training', 'title' => $title];
    $start->modify('+1 day');
  }
}

// 3. Candidatures (une seule date)
$stmt2 = $pdo->query("SELECT nom, date_candidature FROM candidatures");
while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
  $events[] = ['date' => $row['date_candidature'], 'type' => 'meeting', 'title' => "Candidature : " . $row['nom']];
}

echo json_encode([
  'success' => true,
  'events' => $events
]);
