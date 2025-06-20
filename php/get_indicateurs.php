<?php
$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $annee = isset($_GET['annee']) ? intval($_GET['annee']) : date("Y");

    $stmt = $pdo->prepare("SELECT mois, turnover, recrutement_delay, stagiaires FROM indicateurs_rh WHERE annee = ? ORDER BY FIELD(mois, 'Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc')");
    $stmt->execute([$annee]);

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = [
        "labels" => [],
        "turnover" => [],
        "delay" => [],
        "interns" => []
    ];

    foreach ($resultats as $row) {
        $data["labels"][] = $row["mois"];
        $data["turnover"][] = (float)$row["turnover"];
        $data["delay"][] = (int)$row["recrutement_delay"];
        $data["interns"][] = (int)$row["stagiaires"];
    }

    echo json_encode($data);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    http_response_code(500);
}
?>
