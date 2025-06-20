<?php
// get_interns_per_month.php
header('Content-Type: application/json');
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête pour compter les stagiaires par mois (sur date_debut)
    $stmt = $pdo->prepare("
        SELECT 
            MONTH(date_debut) as month, 
            COUNT(*) as count 
        FROM stagiaires 
        WHERE YEAR(date_debut) = :year
        GROUP BY month
        ORDER BY month
    ");
    $stmt->execute(['year' => $year]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialiser un tableau 12 mois à zéro
    $months = [];
    for ($i = 1; $i <= 12; $i++) {
        $months[$i] = 0;
    }

    // Remplir avec les valeurs du résultat
    foreach ($results as $row) {
        $months[(int)$row['month']] = (int)$row['count'];
    }

    // Préparer labels et données pour Chart.js
    $labels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    $counts = array_values($months);

    echo json_encode([
        'success' => true,
        'mois' => $labels,
        'counts' => $counts
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur base de données : ' . $e->getMessage()
    ]);
}
