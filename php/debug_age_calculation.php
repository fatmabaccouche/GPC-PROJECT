<?php
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

echo "<h1>Debug - Calcul des Âges</h1>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer tous les employés avec leurs dates de naissance
    $stmt = $pdo->prepare("
        SELECT id, nom, date_naissance, statut_emploi
        FROM employees 
        WHERE date_naissance IS NOT NULL 
        AND date_naissance != ''
        ORDER BY date_naissance
    ");
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Employés avec dates de naissance :</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Nom</th><th>Date Naissance</th><th>Âge Calculé</th><th>Tranche</th><th>Statut</th></tr>";

    $currentDate = new DateTime();
    $ageRanges = [
        '<25' => 0,
        '25-30' => 0,
        '30-40' => 0,
        '40-50' => 0,
        '>50' => 0
    ];

    foreach ($employees as $employee) {
        try {
            $birthDate = new DateTime($employee['date_naissance']);
            $age = $currentDate->diff($birthDate)->y;
            
            // Déterminer la tranche d'âge
            $tranche = '';
            if ($age < 25) {
                $tranche = '<25';
                $ageRanges['<25']++;
            } elseif ($age >= 25 && $age < 30) {
                $tranche = '25-30';
                $ageRanges['25-30']++;
            } elseif ($age >= 30 && $age < 40) {
                $tranche = '30-40';
                $ageRanges['30-40']++;
            } elseif ($age >= 40 && $age < 50) {
                $tranche = '40-50';
                $ageRanges['40-50']++;
            } else {
                $tranche = '>50';
                $ageRanges['>50']++;
            }
            
            $isActive = ($employee['statut_emploi'] != 'A quitté');
            $statusColor = $isActive ? 'green' : 'red';
            
            echo "<tr>";
            echo "<td>{$employee['id']}</td>";
            echo "<td>{$employee['nom']}</td>";
            echo "<td>{$employee['date_naissance']}</td>";
            echo "<td><strong>$age ans</strong></td>";
            echo "<td><strong>$tranche</strong></td>";
            echo "<td style='color: $statusColor'>{$employee['statut_emploi']}</td>";
            echo "</tr>";
            
        } catch (Exception $e) {
            echo "<tr>";
            echo "<td>{$employee['id']}</td>";
            echo "<td>{$employee['nom']}</td>";
            echo "<td>{$employee['date_naissance']}</td>";
            echo "<td style='color: red'>Erreur: {$e->getMessage()}</td>";
            echo "<td>-</td>";
            echo "<td>{$employee['statut_emploi']}</td>";
            echo "</tr>";
        }
    }
    echo "</table>";

    echo "<h2>Répartition par tranches d'âge (tous employés) :</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Tranche</th><th>Nombre</th></tr>";
    foreach ($ageRanges as $range => $count) {
        echo "<tr><td>$range</td><td>$count</td></tr>";
    }
    echo "</table>";

    // Maintenant, filtrer seulement les employés actifs
    echo "<h2>Employés actifs seulement :</h2>";
    $activeAgeRanges = [
        '<25' => 0,
        '25-30' => 0,
        '30-40' => 0,
        '40-50' => 0,
        '>50' => 0
    ];

    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Nom</th><th>Date Naissance</th><th>Âge</th><th>Tranche</th></tr>";

    foreach ($employees as $employee) {
        if ($employee['statut_emploi'] == 'A quitté') continue;
        
        try {
            $birthDate = new DateTime($employee['date_naissance']);
            $age = $currentDate->diff($birthDate)->y;
            
            // Déterminer la tranche d'âge
            if ($age < 25) {
                $tranche = '<25';
                $activeAgeRanges['<25']++;
            } elseif ($age >= 25 && $age < 30) {
                $tranche = '25-30';
                $activeAgeRanges['25-30']++;
            } elseif ($age >= 30 && $age < 40) {
                $tranche = '30-40';
                $activeAgeRanges['30-40']++;
            } elseif ($age >= 40 && $age < 50) {
                $tranche = '40-50';
                $activeAgeRanges['40-50']++;
            } else {
                $tranche = '>50';
                $activeAgeRanges['>50']++;
            }
            
            echo "<tr>";
            echo "<td>{$employee['id']}</td>";
            echo "<td>{$employee['nom']}</td>";
            echo "<td>{$employee['date_naissance']}</td>";
            echo "<td><strong>$age ans</strong></td>";
            echo "<td><strong>$tranche</strong></td>";
            echo "</tr>";
            
        } catch (Exception $e) {
            echo "<tr>";
            echo "<td>{$employee['id']}</td>";
            echo "<td>{$employee['nom']}</td>";
            echo "<td>{$employee['date_naissance']}</td>";
            echo "<td style='color: red'>Erreur: {$e->getMessage()}</td>";
            echo "<td>-</td>";
            echo "</tr>";
        }
    }
    echo "</table>";

    echo "<h2>Répartition par tranches d'âge (employés actifs seulement) :</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Tranche</th><th>Nombre</th></tr>";
    foreach ($activeAgeRanges as $range => $count) {
        echo "<tr><td>$range</td><td><strong>$count</strong></td></tr>";
    }
    echo "</table>";

    echo "<h2>Test de l'API :</h2>";
    echo "<p><a href='/gpcrh/php/get_age_distribution.php' target='_blank'>Tester l'API get_age_distribution.php</a></p>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>Erreur de connexion : " . $e->getMessage() . "</h2>";
}
?>
