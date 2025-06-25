<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer l'année depuis la requête GET ou prendre l'année actuelle par défaut
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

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
    
    $hasDateDebut = in_array('date_debut', $columns);
    $hasDateFin = in_array('date_fin', $columns);
    $hasCreatedAt = in_array('created_at', $columns);

    $totalStagiaires = 0;
    $method = 'unknown';

    if ($hasDateDebut) {
        // Compter les stagiaires qui ont commencé dans l'année spécifiée
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_stagiaires
            FROM stagiaires 
            WHERE YEAR(date_debut) = :year
        ");
        $stmt->execute(['year' => $year]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalStagiaires = $result['total_stagiaires'] ?: 0;
        $method = 'date_debut';
        
        error_log("Stagiaires par an (date_debut): $totalStagiaires pour l'année $year");
        
    } elseif ($hasCreatedAt) {
        // Utiliser created_at si date_debut n'existe pas
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_stagiaires
            FROM stagiaires 
            WHERE YEAR(created_at) = :year
        ");
        $stmt->execute(['year' => $year]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalStagiaires = $result['total_stagiaires'] ?: 0;
        $method = 'created_at';
        
        error_log("Stagiaires par an (created_at): $totalStagiaires pour l'année $year");
        
    } else {
        // Si pas de colonnes de date, compter tous les stagiaires
        $stmt = $pdo->query("SELECT COUNT(*) as total_stagiaires FROM stagiaires");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalStagiaires = $result['total_stagiaires'] ?: 0;
        $method = 'total_count';
        
        error_log("Stagiaires par an (total): $totalStagiaires (pas de colonne de date)");
    }

    // Informations supplémentaires si on a les dates
    $additionalInfo = [];
    if ($hasDateDebut && $hasDateFin) {
        // Stagiaires actuellement actifs
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as stagiaires_actifs
            FROM stagiaires 
            WHERE date_debut <= CURDATE() 
            AND (date_fin IS NULL OR date_fin >= CURDATE())
        ");
        $stmt->execute();
        $stagiaireActifs = $stmt->fetchColumn();
        $additionalInfo['current_active'] = $stagiaireActifs;
    }

    echo json_encode([
        'success' => true,
        'interns_per_year' => $totalStagiaires,
        'year' => $year,
        'method' => $method,
        'additional_info' => $additionalInfo
    ]);

} catch (PDOException $e) {
    error_log("Erreur PDO get_interns_per_year: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur BDD : ' . $e->getMessage()
    ]);
}
?>
