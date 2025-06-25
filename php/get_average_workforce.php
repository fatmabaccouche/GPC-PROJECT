<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Calculer l'effectif actuel (employés actifs)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as effectif_employes
        FROM employees
        WHERE (statut_emploi != 'A quitté' OR statut_emploi IS NULL OR statut_emploi = 'Actif')
    ");
    $stmt->execute();
    $effectifEmployes = $stmt->fetchColumn();

    // Calculer le nombre de stagiaires actifs
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as effectif_stagiaires
        FROM stagiaires
        WHERE (date_fin IS NULL OR date_fin >= CURDATE())
        AND (date_debut IS NULL OR date_debut <= CURDATE())
    ");
    $stmt->execute();
    $effectifStagiaires = $stmt->fetchColumn();

    // Effectif total = employés + stagiaires
    $effectifActuel = $effectifEmployes + $effectifStagiaires;

    // Vérifier s'il y a des données historiques d'effectif
    $stmt = $pdo->query("SHOW TABLES LIKE 'effectif_historique'");
    $effectifHistoriqueTable = $stmt->fetch();

    if ($effectifHistoriqueTable) {
        // Si on a une table d'historique, calculer la moyenne sur l'année
        $stmt = $pdo->prepare("
            SELECT AVG(effectif) as effectif_moyen, COUNT(*) as nb_mesures
            FROM effectif_historique 
            WHERE YEAR(date_mesure) = YEAR(CURDATE())
        ");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $effectifMoyen = $result['effectif_moyen'] ? round($result['effectif_moyen'], 0) : $effectifActuel;
        $nbMesures = $result['nb_mesures'] ?: 0;
        
        if ($nbMesures > 0) {
            error_log("Effectif moyen calculé depuis historique: $effectifMoyen (basé sur $nbMesures mesures)");
            
            echo json_encode([
                'success' => true,
                'average_workforce' => $effectifMoyen,
                'current_workforce' => $effectifActuel,
                'measurements_count' => $nbMesures,
                'method' => 'historical'
            ]);
            exit;
        }
    }

    // Si pas d'historique, utiliser l'effectif actuel comme moyenne
    // L'effectif moyen est simplement l'effectif actuel (employés + stagiaires)
    $effectifMoyen = $effectifActuel;

    error_log("Effectif moyen calculé: $effectifMoyen (employés: $effectifEmployes, stagiaires: $effectifStagiaires)");

    echo json_encode([
        'success' => true,
        'average_workforce' => $effectifMoyen,
        'current_workforce' => $effectifActuel,
        'employees_count' => $effectifEmployes,
        'interns_count' => $effectifStagiaires,
        'method' => 'current_calculation',
        'message' => 'Effectif moyen basé sur employés actifs + stagiaires actifs'
    ]);

} catch (PDOException $e) {
    error_log("Erreur PDO get_average_workforce: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
