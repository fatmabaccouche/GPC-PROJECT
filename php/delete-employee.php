<?php
// Spécifie que la réponse sera au format JSON
header('Content-Type: application/json');

require 'db.php';

// Récupération des données envoyées en JSON dans le corps de la requête HTTP
$data = json_decode(file_get_contents('php://input'), true);

// Vérification que l'ID est fourni
if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "ID employé manquant"]);
    exit;
}

$id = intval($data['id']);

try {
    // Préparation de la requête de suppression
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    
    // Exécution de la requête
    $stmt->execute([$id]);
    
    // Vérifier si une ligne a été supprimée
    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Employé supprimé avec succès"]);
    } else {
        echo json_encode(["success" => false, "message" => "Employé introuvable"]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Erreur de suppression : " . $e->getMessage()]);
}
?>
