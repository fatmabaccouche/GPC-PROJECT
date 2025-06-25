<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Calcule l'effectif moyen par mois
    $stmt = $pdo->query("
        SELECT COUNT(*) AS nb_employes
        FROM employees
        WHERE statut = 'actif'
    ");

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $effectif = $result ? (int)$result['nb_employes'] : 0;

    echo json_encode([
        'success' => true,
        'effectif' => $effectif
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
