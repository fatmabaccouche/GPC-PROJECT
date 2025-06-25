<?php
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

echo "<h1>Diagnostic du Taux de Turnover</h1>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>✓ Connexion à la base de données réussie</h2>";
    
    // Vérifier la structure de la table employees
    echo "<h3>Structure de la table employees :</h3>";
    $stmt = $pdo->query("DESCRIBE employees");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Compter le total d'employés
    $stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM employees");
    $total = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<h3>Total employés : $total</h3>";
    
    // Compter les employés par statut
    echo "<h3>Répartition par statut :</h3>";
    $stmtStatus = $pdo->query("SELECT statut_emploi, COUNT(*) as count FROM employees GROUP BY statut_emploi");
    $statuses = $stmtStatus->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Statut</th><th>Nombre</th></tr>";
    foreach ($statuses as $status) {
        echo "<tr>";
        echo "<td>" . ($status['statut_emploi'] ?: 'NULL/Vide') . "</td>";
        echo "<td>{$status['count']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Compter spécifiquement ceux qui ont quitté
    $stmtQuitte = $pdo->prepare("SELECT COUNT(*) as quitte FROM employees WHERE statut_emploi = 'A quitté'");
    $stmtQuitte->execute();
    $quitte = $stmtQuitte->fetch(PDO::FETCH_ASSOC)['quitte'];
    echo "<h3>Employés ayant quitté : $quitte</h3>";
    
    // Calculer le turnover
    $turnover = ($total > 0) ? round(($quitte / $total) * 100, 2) : 0;
    echo "<h3 style='color: green;'>Taux de turnover calculé : $turnover%</h3>";
    
    // Afficher quelques exemples d'employés
    echo "<h3>Exemples d'employés :</h3>";
    $stmtExamples = $pdo->query("SELECT id, nom, statut_emploi FROM employees LIMIT 10");
    $examples = $stmtExamples->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>ID</th><th>Nom</th><th>Statut</th></tr>";
    foreach ($examples as $emp) {
        echo "<tr>";
        echo "<td>{$emp['id']}</td>";
        echo "<td>{$emp['nom']}</td>";
        echo "<td>" . ($emp['statut_emploi'] ?: 'NULL/Vide') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>✗ Erreur de connexion : " . $e->getMessage() . "</h2>";
}
?>
