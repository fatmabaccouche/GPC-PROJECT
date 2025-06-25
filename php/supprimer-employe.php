<?php
require_once 'db.php';

// Vérifier si l'ID est fourni
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID employé manquant']);
    exit;
}

$id = intval($_POST['id']);

try {
    // Vérifier si l'employé existe
    $checkStmt = $pdo->prepare("SELECT id FROM employees WHERE id = ?");
    $checkStmt->execute([$id]);
    
    if ($checkStmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Employé introuvable']);
        exit;
    }
    
    // Supprimer l'employé
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Employé supprimé avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?>