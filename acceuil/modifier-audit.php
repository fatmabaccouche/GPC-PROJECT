<?php
require '../php/db.php';

try {
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        throw new Exception("ID de l'audit manquant");
    }

    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM audits WHERE id = ?");
    $stmt->execute([$id]);
    $audit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$audit) {
        throw new Exception("Audit non trouvé");
    }

    // S'assurer que les champs de date sont présents
    if (!isset($audit['date_audit'])) {
        $audit['date_audit'] = '';
    }
    if (!isset($audit['date_echeance'])) {
        $audit['date_echeance'] = '';
    }

    header('Content-Type: application/json');
    echo json_encode($audit);

} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
