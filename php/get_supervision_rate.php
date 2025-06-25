<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si la table stagiaires existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'stagiaires'");
    $stagiairesTable = $stmt->fetch();

    if (!$stagiairesTable) {
        echo json_encode([
            'success' => false,
            'message' => 'Table stagiaires non trouvée'
        ]);
        exit;
    }

    // Vérifier les colonnes disponibles dans la table stagiaires
    $stmt = $pdo->query("SHOW COLUMNS FROM stagiaires");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $hasEncadrant = in_array('encadrant', $columns);
    $hasEncadrantId = in_array('encadrant_id', $columns);
    $hasDateDebut = in_array('date_debut', $columns);
    $hasDateFin = in_array('date_fin', $columns);

    // Compter le nombre total de stagiaires actifs
    if ($hasDateDebut && $hasDateFin) {
        // Stagiaires actuellement actifs (date_debut <= aujourd'hui <= date_fin ou date_fin NULL)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_stagiaires
            FROM stagiaires 
            WHERE date_debut <= CURDATE() 
            AND (date_fin IS NULL OR date_fin >= CURDATE())
        ");
    } else {
        // Si pas de dates, compter tous les stagiaires
        $stmt = $pdo->prepare("SELECT COUNT(*) as total_stagiaires FROM stagiaires");
    }
    
    $stmt->execute();
    $totalStagiaires = $stmt->fetchColumn();

    // Compter le nombre de stagiaires avec encadrant
    $stagiaireAvecEncadrant = 0;
    
    if ($hasEncadrant) {
        // Si on a une colonne encadrant
        if ($hasDateDebut && $hasDateFin) {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as stagiaires_encadres
                FROM stagiaires 
                WHERE date_debut <= CURDATE() 
                AND (date_fin IS NULL OR date_fin >= CURDATE())
                AND encadrant IS NOT NULL 
                AND encadrant != ''
            ");
        } else {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as stagiaires_encadres
                FROM stagiaires 
                WHERE encadrant IS NOT NULL 
                AND encadrant != ''
            ");
        }
        $stmt->execute();
        $stagiaireAvecEncadrant = $stmt->fetchColumn();
        
    } elseif ($hasEncadrantId) {
        // Si on a une colonne encadrant_id
        if ($hasDateDebut && $hasDateFin) {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as stagiaires_encadres
                FROM stagiaires 
                WHERE date_debut <= CURDATE() 
                AND (date_fin IS NULL OR date_fin >= CURDATE())
                AND encadrant_id IS NOT NULL 
                AND encadrant_id > 0
            ");
        } else {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as stagiaires_encadres
                FROM stagiaires 
                WHERE encadrant_id IS NOT NULL 
                AND encadrant_id > 0
            ");
        }
        $stmt->execute();
        $stagiaireAvecEncadrant = $stmt->fetchColumn();
    }

    // Calculer le taux d'encadrement
    $tauxEncadrement = 0;
    if ($totalStagiaires > 0) {
        $tauxEncadrement = round(($stagiaireAvecEncadrant / $totalStagiaires) * 100, 1);
    }

    // Déterminer la méthode utilisée
    $method = 'unknown';
    if ($hasEncadrant) {
        $method = 'encadrant_column';
    } elseif ($hasEncadrantId) {
        $method = 'encadrant_id_column';
    } else {
        $method = 'no_supervisor_data';
    }

    error_log("Taux d'encadrement calculé: $tauxEncadrement% ($stagiaireAvecEncadrant/$totalStagiaires)");

    echo json_encode([
        'success' => true,
        'supervision_rate' => $tauxEncadrement,
        'total_interns' => $totalStagiaires,
        'supervised_interns' => $stagiaireAvecEncadrant,
        'unsupervised_interns' => $totalStagiaires - $stagiaireAvecEncadrant,
        'method' => $method,
        'available_columns' => [
            'encadrant' => $hasEncadrant,
            'encadrant_id' => $hasEncadrantId,
            'date_debut' => $hasDateDebut,
            'date_fin' => $hasDateFin
        ]
    ]);

} catch (PDOException $e) {
    error_log("Erreur PDO get_supervision_rate: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
