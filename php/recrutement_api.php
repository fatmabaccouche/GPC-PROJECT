<?php
header('Content-Type: application/json');

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=rhgpc;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

// Lecture du JSON ou des données GET
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? ($_GET['action'] ?? '');

// Récupération d'un candidat par ID
if ($action === 'get' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM candidatures WHERE id = ?");
    $stmt->execute([$id]);
    $candidat = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($candidat) {
        echo json_encode(['success' => true, 'candidat' => $candidat]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Candidat introuvable']);
    }
    exit;
}

// Ajouter un candidat
if ($action === 'add') {
    $stmt = $pdo->prepare("INSERT INTO candidatures (nom, poste, telephone, cv, statut, entretien) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['nom'],
        $data['poste'],
        $data['telephone'],
        $data['cv'],
        $data['statut'],
        $data['entretien']
    ]);
    echo json_encode(['success' => true]);
    exit;
}

// Modifier un candidat
if ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE candidatures SET nom = ?, poste = ?, telephone = ?, cv = ?, statut = ?, entretien = ? WHERE id = ?");
    $stmt->execute([
        $data['nom'],
        $data['poste'],
        $data['telephone'],
        $data['cv'],
        $data['statut'],
        $data['entretien'],
        $data['id']
    ]);
    echo json_encode(['success' => true]);
    exit;
}

// Supprimer un candidat
if ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM candidatures WHERE id = ?");
    $stmt->execute([$data['id']]);
    echo json_encode(['success' => true]);
    exit;
}

// Mettre à jour uniquement le statut
if ($action === 'updateStatut') {
    $stmt = $pdo->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
    $stmt->execute([$data['statut'], $data['id']]);
    echo json_encode(['success' => true]);
    exit;
}

// Liste de tous les candidats (optionnel si appelé seul via fetch)
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM candidatures ORDER BY id DESC");
    $candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($candidats);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
