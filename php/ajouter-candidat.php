<?php
$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $stmt = $pdo->prepare("INSERT INTO candidatures 
   (nom, poste, telephone, cv, statut, date_candidature, date_entree) 
   VALUES (:nom, :poste, :telephone, :cv, :statut, :date_candidature, :date_entree)");


  $stmt->execute([
    ':nom' => $_POST['nom'],
    ':poste' => $_POST['poste'],
    ':telephone' => $_POST['telephone'],
    ':cv' => $_POST['cv'],
    ':statut' => $_POST['statut'],
    ':date_candidature' => $_POST['date_candidature'],
    ':date_entree' => $_POST['date_entree']
  ]);

  echo json_encode(["success" => true]);
} catch (PDOException $e) {
  echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
