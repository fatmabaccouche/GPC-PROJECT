<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = new PDO('mysql:host=localhost;dbname=rhgpc;charset=utf8', 'root', '');
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur DB: ' . $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM priorites_rh ORDER BY date_ajout DESC");
    $priorites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'priorites' => $priorites]);
    exit;
}

if ($action === 'add') {
    $input = json_decode(file_get_contents('php://input'), true);
    $titre = $input['titre'] ?? '';
    $description = $input['description'] ?? '';
    $module = $input['module'] ?? '';

    if (empty($titre)) {
        echo json_encode(['success' => false, 'message' => 'Le titre est obligatoire']);
        exit;
    }

    $allowedModules = ['audit', 'formation', 'evenement', 'documents', 'stagiaires', 'recrutement'];
    if (!in_array($module, $allowedModules)) {
        $module = 'audit';
    }

    $stmt = $pdo->prepare("INSERT INTO priorites_rh (titre, description, statut, module) VALUES (?, ?, 'en attente', ?)");
    $success = $stmt->execute([$titre, $description, $module]);
    echo json_encode(['success' => $success]);
    exit;
}

if ($action === 'update') {
    $id = $_GET['id'] ?? 0;
    $input = json_decode(file_get_contents('php://input'), true);
    $titre = $input['titre'] ?? '';
    $description = $input['description'] ?? '';
    $module = $input['module'] ?? '';
    $statut = $input['statut'] ?? '';

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID manquant']);
        exit;
    }

    $allowedModules = ['audit', 'formation', 'evenement', 'documents', 'stagiaires', 'recrutement'];
    if (!in_array($module, $allowedModules)) {
        $module = 'audit';
    }

    // Met à jour titre, description et module
    $stmt = $pdo->prepare("UPDATE priorites_rh SET titre = ?, description = ?, module = ? WHERE id = ?");
    $success = $stmt->execute([$titre, $description, $module, $id]);

    // Si statut terminee est demandé, supprime la tâche
    if ($success && $statut === 'terminee') {
        $stmt = $pdo->prepare("DELETE FROM priorites_rh WHERE id = ?");
        $stmt->execute([$id]);
    }

    echo json_encode(['success' => $success]);
    exit;
}

if ($action === 'delete') {
    $id = $_GET['id'] ?? 0;
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM priorites_rh WHERE id = ?");
        $success = $stmt->execute([$id]);
        echo json_encode(['success' => $success]);
    } else {
        echo json_encode(['success' => false, 'message' => 'ID manquant']);
    }
    exit;
}

if ($action === 'complete_all') {
    $pdo->exec("DELETE FROM priorites_rh WHERE statut = 'en attente'");
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'clear_all') {
    $pdo->exec("DELETE FROM priorites_rh");
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue']);
?>
