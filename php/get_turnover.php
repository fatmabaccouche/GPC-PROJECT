<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer le nombre total d'employés
    $stmtTotal = $pdo->query("SELECT COUNT(*) FROM employees");
    $total = (int)$stmtTotal->fetchColumn();

    // Récupérer le nombre d'employés ayant quitté
    $stmtQuitte = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE statut_emploi = 'A quitté'");
    $stmtQuitte->execute();
    $quitte = (int)$stmtQuitte->fetchColumn();

    // Calcul du taux de turnover
    $turnover = ($total > 0) ? round(($quitte / $total) * 100, 2) : 0;

    // Ajouter des logs pour le débogage
    error_log("Total employés: $total");
    error_log("Employés ayant quitté: $quitte");
    error_log("Taux de turnover calculé: $turnover");

    echo json_encode([
        'success' => true,
        'total' => $total,
        'quitte' => $quitte,
        'turnover' => $turnover
    ]);
} catch (PDOException $e) {
    error_log("Erreur PDO: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
