<?php
require '../php/db.php';

try {
    echo "<h2>Vérification de la structure de la table audits</h2>";
    
    // Vérifier la structure de la table
    $stmt = $pdo->query("DESCRIBE audits");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th><th>Extra</th></tr>";
    
    $hasDateAudit = false;
    $hasDateEcheance = false;
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Extra']) . "</td>";
        echo "</tr>";
        
        if ($column['Field'] === 'date_audit') $hasDateAudit = true;
        if ($column['Field'] === 'date_echeance') $hasDateEcheance = true;
    }
    echo "</table>";
    
    echo "<h3>État des colonnes requises :</h3>";
    echo "<p>date_audit : " . ($hasDateAudit ? "✅ Existe" : "❌ Manquante") . "</p>";
    echo "<p>date_echeance : " . ($hasDateEcheance ? "✅ Existe" : "❌ Manquante") . "</p>";
    
    if (!$hasDateAudit || !$hasDateEcheance) {
        echo "<h3>🔧 Action requise :</h3>";
        echo "<p><a href='migrate-audit-dates.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Exécuter la migration</a></p>";
    } else {
        echo "<h3>✅ Tout est en ordre !</h3>";
        echo "<p>Les colonnes de date sont présentes. Vous pouvez utiliser le formulaire d'audit.</p>";
    }
    
    echo "<p><a href='audit.php'>← Retour à la page des audits</a></p>";
    
} catch (Exception $e) {
    echo "<h3>❌ Erreur :</h3>";
    echo "<p style='color: red;'>" . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
