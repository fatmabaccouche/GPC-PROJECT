<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les dates de naissance des employés actifs
    $stmt = $pdo->prepare("
        SELECT date_naissance 
        FROM employees 
        WHERE date_naissance IS NOT NULL 
        AND date_naissance != '' 
        AND (statut_emploi != 'A quitté' OR statut_emploi IS NULL OR statut_emploi = 'Actif')
    ");
    $stmt->execute();
    $dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Initialiser les tranches d'âge
    $ageRanges = [
        '<25' => 0,
        '25-30' => 0,
        '30-40' => 0,
        '40-50' => 0,
        '>50' => 0
    ];

    $totalEmployees = 0;
    $validAges = [];
    $currentDate = new DateTime();

    if (empty($dates)) {
        // Si pas de dates de naissance, générer des données d'exemple basées sur le nombre d'employés
        $stmt = $pdo->query("SELECT COUNT(*) FROM employees WHERE (statut_emploi != 'A quitté' OR statut_emploi IS NULL OR statut_emploi = 'Actif')");
        $totalEmployees = $stmt->fetchColumn();
        
        if ($totalEmployees > 0) {
            // Répartition réaliste estimée
            $ageRanges['<25'] = max(1, round($totalEmployees * 0.15)); // 15%
            $ageRanges['25-30'] = max(1, round($totalEmployees * 0.25)); // 25%
            $ageRanges['30-40'] = max(1, round($totalEmployees * 0.35)); // 35%
            $ageRanges['40-50'] = max(1, round($totalEmployees * 0.20)); // 20%
            $ageRanges['>50'] = max(0, $totalEmployees - array_sum($ageRanges)); // Le reste
            
            error_log("Répartition des âges estimée pour $totalEmployees employés");
            
            echo json_encode([
                'success' => true,
                'age_distribution' => $ageRanges,
                'total_employees' => $totalEmployees,
                'method' => 'estimated',
                'message' => 'Répartition estimée (dates de naissance manquantes)'
            ]);
            exit;
        }
    }

    // Calculer l'âge de chaque employé et les classer par tranche
    foreach ($dates as $dateNaissance) {
        try {
            $birthDate = new DateTime($dateNaissance);
            $age = $currentDate->diff($birthDate)->y;
            
            // Vérifier que l'âge est réaliste (entre 16 et 80 ans)
            if ($age >= 16 && $age <= 80) {
                $validAges[] = $age;
                $totalEmployees++;
                
                // Classer dans la bonne tranche d'âge
                if ($age < 25) {
                    $ageRanges['<25']++;
                } elseif ($age >= 25 && $age < 30) {
                    $ageRanges['25-30']++;
                } elseif ($age >= 30 && $age < 40) {
                    $ageRanges['30-40']++;
                } elseif ($age >= 40 && $age < 50) {
                    $ageRanges['40-50']++;
                } else { // >= 50
                    $ageRanges['>50']++;
                }
            }
        } catch (Exception $e) {
            // Ignorer les dates invalides
            error_log("Date de naissance invalide: $dateNaissance");
            continue;
        }
    }

    if ($totalEmployees === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Aucune date de naissance valide trouvée'
        ]);
        exit;
    }

    // Calculer des statistiques supplémentaires
    $averageAge = count($validAges) > 0 ? round(array_sum($validAges) / count($validAges), 1) : 0;
    $minAge = count($validAges) > 0 ? min($validAges) : 0;
    $maxAge = count($validAges) > 0 ? max($validAges) : 0;

    // Logs pour le débogage
    error_log("Répartition des âges calculée:");
    foreach ($ageRanges as $range => $count) {
        error_log("  $range: $count employés");
    }
    error_log("Âge moyen: $averageAge ans");

    echo json_encode([
        'success' => true,
        'age_distribution' => $ageRanges,
        'total_employees' => $totalEmployees,
        'average_age' => $averageAge,
        'min_age' => $minAge,
        'max_age' => $maxAge,
        'method' => 'calculated'
    ]);

} catch (PDOException $e) {
    error_log("Erreur PDO get_age_distribution: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
