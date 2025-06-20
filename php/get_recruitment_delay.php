<?php
$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer l'année depuis la requête GET ou prendre l'année actuelle par défaut
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

    $mois = [];
    $delais = [];

    for ($m = 1; $m <= 12; $m++) {
        $stmt = $pdo->prepare("
            SELECT 
              DATEDIFF(date_entree, date_candidature) AS delai
            FROM candidatures
            WHERE 
              YEAR(date_candidature) = :year 
              AND MONTH(date_candidature) = :month
              AND date_entree IS NOT NULL
              AND date_entree > date_candidature
        ");
        $stmt->execute([
            ':year' => $year,
            ':month' => $m
        ]);
        $delais_rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $moyenne = 0;
        if (count($delais_rows) > 0) {
            $moyenne = round(array_sum($delais_rows) / count($delais_rows));
        }

        $mois[] = date('F', mktime(0, 0, 0, $m, 1)); // Janvier, Février, etc.
        $delais[] = $moyenne;
    }

    echo json_encode([
        'success' => true,
        'mois' => $mois,
        'delais' => $delais
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
