<?php
require '../php/db.php';

try {
    echo "<h2>Migration des colonnes de date pour la table audits</h2>";
    
    // Vérifier si les colonnes existent
    $checkColumns = $pdo->query("SHOW COLUMNS FROM audits");
    $columns = $checkColumns->fetchAll(PDO::FETCH_COLUMN);
    
    $hasDateAudit = in_array('date_audit', $columns);
    $hasDateEcheance = in_array('date_echeance', $columns);
    
    echo "<p><strong>Colonnes existantes :</strong> " . implode(', ', $columns) . "</p>";
    
    // Ajouter date_audit si elle n'existe pas
    if (!$hasDateAudit) {
        $pdo->exec("ALTER TABLE audits ADD COLUMN date_audit DATE COMMENT 'Date prévue de l\'audit'");
        echo "<p>✅ Colonne 'date_audit' ajoutée avec succès</p>";
    } else {
        echo "<p>ℹ️ Colonne 'date_audit' existe déjà</p>";
    }
    
    // Ajouter date_echeance si elle n'existe pas
    if (!$hasDateEcheance) {
        $pdo->exec("ALTER TABLE audits ADD COLUMN date_echeance DATE COMMENT 'Date limite pour terminer l\'audit'");
        echo "<p>✅ Colonne 'date_echeance' ajoutée avec succès</p>";
    } else {
        echo "<p>ℹ️ Colonne 'date_echeance' existe déjà</p>";
    }
    
    // Mettre à jour les audits existants qui n'ont pas de dates
    $updateQuery = "UPDATE audits SET 
                    date_audit = COALESCE(date_audit, DATE_ADD(CURDATE(), INTERVAL 10 DAY)),
                    date_echeance = COALESCE(date_echeance, DATE_ADD(CURDATE(), INTERVAL 3 DAY))
                    WHERE id IS NOT NULL";
    
    $stmt = $pdo->prepare($updateQuery);
    $stmt->execute();
    $updatedRows = $stmt->rowCount();
    
    echo "<p>✅ $updatedRows audit(s) mis à jour avec des dates par défaut</p>";
    
    // Afficher la nouvelle structure
    echo "<h3>Structure finale de la table audits :</h3>";
    $structure = $pdo->query("DESCRIBE audits");
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th><th>Extra</th></tr>";
    
    while ($row = $structure->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>✅ Migration terminée avec succès !</h3>";
    echo "<p><a href='audit.php'>← Retour à la page des audits</a></p>";
    
} catch (Exception $e) {
    echo "<h3>❌ Erreur lors de la migration :</h3>";
    echo "<p style='color: red;'>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='audit.php'>← Retour à la page des audits</a></p>";
}
?>
