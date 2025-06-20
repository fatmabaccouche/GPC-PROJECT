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

    echo json_encode([
        'success' => true,
        'total' => $total,
        'quitte' => $quitte,
        'turnover' => $turnover
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
