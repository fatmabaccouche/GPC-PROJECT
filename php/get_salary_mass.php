<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si la colonne salaire existe dans la table employees
    $stmt = $pdo->query("SHOW COLUMNS FROM employees LIKE 'salaire'");
    $salaireColumn = $stmt->fetch();

    if ($salaireColumn) {
        // Si la colonne salaire existe, calculer la masse salariale réelle
        $stmt = $pdo->prepare("
            SELECT SUM(salaire) as masse_salariale, COUNT(*) as nb_employes 
            FROM employees 
            WHERE salaire IS NOT NULL 
            AND salaire > 0 
            AND (statut_emploi != 'A quitté' OR statut_emploi IS NULL OR statut_emploi = 'Actif')
        ");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $masseSalariale = $result['masse_salariale'] ?: 0;
        $nbEmployes = $result['nb_employes'] ?: 0;
        
        error_log("Masse salariale calculée: $masseSalariale pour $nbEmployes employés");
        
        echo json_encode([
            'success' => true,
            'salary_mass' => round($masseSalariale, 2),
            'employees_count' => $nbEmployes,
            'method' => 'calculated'
        ]);
    } else {
        // Si pas de colonne salaire, estimer basé sur le nombre d'employés
        $stmt = $pdo->query("SELECT COUNT(*) FROM employees WHERE (statut_emploi != 'A quitté' OR statut_emploi IS NULL OR statut_emploi = 'Actif')");
        $nbEmployes = $stmt->fetchColumn();
        
        if ($nbEmployes > 0) {
            // Estimation: salaire moyen basé sur le nombre d'employés (déterministe)
            $salaireMoyen = 25000 + (($nbEmployes * 1000) % 20000); // Entre 25000 et 45000 € basé sur le nombre d'employés
            $masseSalariale = $nbEmployes * $salaireMoyen;
            
            error_log("Masse salariale estimée: $masseSalariale pour $nbEmployes employés (salaire moyen: $salaireMoyen)");
            
            echo json_encode([
                'success' => true,
                'salary_mass' => $masseSalariale,
                'employees_count' => $nbEmployes,
                'average_salary' => $salaireMoyen,
                'method' => 'estimated',
                'message' => 'Masse salariale estimée (données de salaire manquantes)'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Aucun employé trouvé'
            ]);
        }
    }

} catch (PDOException $e) {
    error_log("Erreur PDO get_salary_mass: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
