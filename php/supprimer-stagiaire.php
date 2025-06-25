<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$id = (int)$_GET['id'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Supprimer le fichier CV si existe
    $stmt = $pdo->prepare("SELECT cv_url FROM stagiaires WHERE id = ?");
    $stmt->execute([$id]);
    $cv = $stmt->fetchColumn();
    if ($cv && file_exists($cv)) {
        unlink($cv);
    }

    // Supprimer le stagiaire
    $stmt = $pdo->prepare("DELETE FROM stagiaires WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
