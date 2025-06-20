<?php
// update_status.php

header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Lire le JSON reçu
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id']) || !isset($data['status'])) {
        echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
        exit;
    }

    $id = intval($data['id']);
    $status = $data['status'];

    // Mise à jour dans la BDD
    $stmt = $pdo->prepare("UPDATE employees SET statut_emploi = :status WHERE id = :id");
    $stmt->execute(['status' => $status, 'id' => $id]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
