<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'] ?? '';
    $poste = $_POST['poste'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $cv = $_POST['cv'] ?? '';
    $statut = $_POST['statut'] ?? 'En attente';
    $entretien = $_POST['entretien'] ?? 'Non planifié';

    $stmt = $pdo->prepare("INSERT INTO candidatures (nom, poste, telephone, cv, statut, entretien) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $poste, $telephone, $cv, $statut, $entretien]);

    echo json_encode(["success" => true]);
}
?>
