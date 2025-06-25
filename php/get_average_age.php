<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Calcul de la moyenne d'âge à partir de date_naissance (en années)
    // Utilisation de TIMESTAMPDIFF pour calculer l'âge de chaque employé
    $stmt = $pdo->query("SELECT AVG(TIMESTAMPDIFF(YEAR, date_naissance, CURDATE())) AS moyenne_age FROM employees WHERE date_naissance IS NOT NULL");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $moyenne_age = $result ? round($result['moyenne_age'], 1) : 0;

    error_log("Moyenne d'âge calculée à partir de date_naissance: $moyenne_age");

    echo json_encode([
        'success' => true,
        'average_age' => $moyenne_age
    ]);
} catch (PDOException $e) {
    error_log("Erreur PDO moyenne d'âge: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
