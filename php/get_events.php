<?php
header('Content-Type: application/json');

try {
  require_once('../php/db_connect.php');
} catch (Exception $e) {
  echo json_encode([
    'success' => false,
    'error' => 'Erreur de connexion à la base de données: ' . $e->getMessage()
  ]);
  exit;
}

$events = [];
$currentYear = date('Y');

// 1. Jours fériés fixes (année courante)
$feries = [
  "$currentYear-01-01" => "Nouvel An",
  "$currentYear-03-20" => "Fête de l'Indépendance",
  "$currentYear-04-09" => "Fête des Martyrs",
  "$currentYear-05-01" => "Fête du Travail",
  "$currentYear-07-25" => "Fête de la République",
  "$currentYear-08-13" => "Fête de la Femme",
  "$currentYear-10-15" => "Fête de l'Évacuation",
  "$currentYear-12-17" => "Révolution"
];
foreach ($feries as $date => $titre) {
  $events[] = ['date' => $date, 'type' => 'holiday', 'title' => $titre];
}

// 2. Formations : chaque jour de formation entre date_debut et date_fin
try {
  $stmt = $pdo->query("SELECT titre, date_debut, date_fin FROM formations WHERE YEAR(date_debut) = $currentYear OR YEAR(date_fin) = $currentYear");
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
} catch (PDOException $e) {
  // Table formations n'existe peut-être pas, continuer sans erreur
  error_log("Erreur formations: " . $e->getMessage());
}

// 3. Candidatures (une seule date)
try {
  $stmt2 = $pdo->query("SELECT nom, date_candidature FROM candidatures WHERE YEAR(date_candidature) = $currentYear");
  while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    $events[] = ['date' => $row['date_candidature'], 'type' => 'meeting', 'title' => "Candidature : " . $row['nom']];
  }
} catch (PDOException $e) {
  // Table candidatures n'existe peut-être pas, continuer sans erreur
  error_log("Erreur candidatures: " . $e->getMessage());
}

echo json_encode([
  'success' => true,
  'events' => $events,
  'debug' => [
    'total_events' => count($events),
    'current_year' => $currentYear,
    'timestamp' => date('Y-m-d H:i:s')
  ]
]);
