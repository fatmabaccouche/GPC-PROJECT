<?php
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=rhgpc;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

// Lecture des données JSON envoyées
$data = json_decode(file_get_contents("php://input"), true);

// Détermination de l'action
$action = $data['action'] ?? ($_GET['action'] ?? '');

// Récupération d'une formation par ID (pour pré-remplir le formulaire de modification)
if ($action === 'get' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
    $stmt->execute([$id]);
    $formation = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($formation) {
        echo json_encode(['success' => true, 'formation' => $formation]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Formation introuvable']);
    }
    exit;
}

// Ajouter une formation
if ($action === 'add') {
    $stmt = $pdo->prepare("INSERT INTO formations (titre, formateur, date_debut, date_fin, description, statut) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['titre'],
        $data['formateur'],
        $data['dateDebut'],
        $data['dateFin'],
        $data['description'],
        $data['statut']
    ]);
    echo json_encode(['success' => true]);
    exit;
}

// Modifier une formation
if ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE formations SET titre = ?, formateur = ?, date_debut = ?, date_fin = ?, description = ?, statut = ? WHERE id = ?");
    $stmt->execute([
        $data['titre'],
        $data['formateur'],
        $data['dateDebut'],
        $data['dateFin'],
        $data['description'],
        $data['statut'],
        $data['id']
    ]);
    echo json_encode(['success' => true]);
    exit;
}

// Supprimer une formation
if ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
    $stmt->execute([$data['id']]);
    echo json_encode(['success' => true]);
    exit;
}

// Mettre à jour uniquement le statut
if ($action === 'updateStatut') {
    $stmt = $pdo->prepare("UPDATE formations SET statut = ? WHERE id = ?");
    $stmt->execute([$data['statut'], $data['id']]);
    echo json_encode(['success' => true]);
    exit;
}

// Action non reconnue
echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
