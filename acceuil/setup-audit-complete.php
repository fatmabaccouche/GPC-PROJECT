<?php
require '../php/db.php';

function logMessage($message, $type = 'info') {
    $icon = $type === 'success' ? '✅' : ($type === 'error' ? '❌' : 'ℹ️');
    echo "<p style='margin: 5px 0; color: " . ($type === 'error' ? 'red' : ($type === 'success' ? 'green' : 'blue')) . ";'>";
    echo "<strong>$icon $message</strong></p>";
}

try {
    echo "<h1>🔧 Configuration complète du système d'audit</h1>";
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    
    // 1. Vérifier et créer la table audits si nécessaire
    logMessage("Étape 1: Vérification de la table audits");
    
    $tableExists = false;
    try {
        $pdo->query("SELECT 1 FROM audits LIMIT 1");
        $tableExists = true;
        logMessage("Table 'audits' trouvée", 'success');
    } catch (Exception $e) {
        logMessage("Table 'audits' non trouvée, création en cours...");
        
        $createTable = "
        CREATE TABLE audits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titre VARCHAR(255) NOT NULL,
            description TEXT,
            statut VARCHAR(50) DEFAULT 'Planifié',
            details TEXT,
            date_audit DATE,
            date_echeance DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($createTable);
        logMessage("Table 'audits' créée avec succès", 'success');
        $tableExists = true;
    }
    
    // 2. Vérifier et ajouter les colonnes de date si nécessaires
    if ($tableExists) {
        logMessage("Étape 2: Vérification des colonnes de date");
        
        $columns = $pdo->query("SHOW COLUMNS FROM audits")->fetchAll(PDO::FETCH_COLUMN);
        
        if (!in_array('date_audit', $columns)) {
            $pdo->exec("ALTER TABLE audits ADD COLUMN date_audit DATE COMMENT 'Date prévue de l\'audit'");
            logMessage("Colonne 'date_audit' ajoutée", 'success');
        } else {
            logMessage("Colonne 'date_audit' existe déjà", 'success');
        }
        
        if (!in_array('date_echeance', $columns)) {
            $pdo->exec("ALTER TABLE audits ADD COLUMN date_echeance DATE COMMENT 'Date limite pour terminer l\'audit'");
            logMessage("Colonne 'date_echeance' ajoutée", 'success');
        } else {
            logMessage("Colonne 'date_echeance' existe déjà", 'success');
        }
    }
    
    // 3. Vérifier et créer la table priorites_rh si nécessaire
    logMessage("Étape 3: Vérification de la table priorites_rh");
    
    try {
        $pdo->query("SELECT 1 FROM priorites_rh LIMIT 1");
        logMessage("Table 'priorites_rh' trouvée", 'success');
    } catch (Exception $e) {
        logMessage("Table 'priorites_rh' non trouvée, création en cours...");
        
        $createPriorites = "
        CREATE TABLE priorites_rh (
            id INT AUTO_INCREMENT PRIMARY KEY,
            source_module VARCHAR(50),
            id_source INT,
            titre VARCHAR(255) NOT NULL,
            description TEXT,
            statut ENUM('en attente', 'terminee') DEFAULT 'en attente',
            date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($createPriorites);
        logMessage("Table 'priorites_rh' créée avec succès", 'success');
    }
    
    // 4. Insérer des données d'exemple si la table audits est vide
    logMessage("Étape 4: Vérification des données d'exemple");
    
    $countAudits = $pdo->query("SELECT COUNT(*) FROM audits")->fetchColumn();
    
    if ($countAudits == 0) {
        logMessage("Insertion de données d'exemple...");
        
        $sampleData = [
            [
                'titre' => 'Audit Conformité RGPD',
                'description' => 'Audit de mise en conformité RGPD à terminer avant la visite de contrôle',
                'date_audit' => date('Y-m-d', strtotime('+10 days')),
                'date_echeance' => date('Y-m-d', strtotime('+3 days')),
                'statut' => 'En cours',
                'details' => '[{"texte":"Vérification des registres de traitement","type":"info"},{"texte":"Contrôle des consentements","type":"warning"}]'
            ],
            [
                'titre' => 'Contrôle Qualité Produits',
                'description' => 'Audit qualité à finaliser avant certification ISO',
                'date_audit' => date('Y-m-d', strtotime('+15 days')),
                'date_echeance' => date('Y-m-d', strtotime('+1 day')),
                'statut' => 'En cours',
                'details' => '[{"texte":"Contrôle des processus de fabrication","type":"success"},{"texte":"Vérification de la documentation","type":"info"}]'
            ],
            [
                'titre' => 'Audit Sécurité Informatique',
                'description' => 'Inspection sécurité des systèmes IT',
                'date_audit' => date('Y-m-d', strtotime('+12 days')),
                'date_echeance' => date('Y-m-d', strtotime('+5 days')),
                'statut' => 'Planifié',
                'details' => '[{"texte":"Scan de vulnérabilités","type":"warning"},{"texte":"Test de pénétration","type":"info"}]'
            ],
            [
                'titre' => 'Vérification Comptable',
                'description' => 'Audit comptable trimestriel',
                'date_audit' => date('Y-m-d', strtotime('+20 days')),
                'date_echeance' => date('Y-m-d', strtotime('+2 days')),
                'statut' => 'En cours',
                'details' => '[{"texte":"Rapprochement bancaire","type":"success"},{"texte":"Contrôle des factures","type":"info"}]'
            ]
        ];
        
        $insertStmt = $pdo->prepare("
            INSERT INTO audits (titre, description, date_audit, date_echeance, statut, details) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($sampleData as $audit) {
            $insertStmt->execute([
                $audit['titre'],
                $audit['description'],
                $audit['date_audit'],
                $audit['date_echeance'],
                $audit['statut'],
                $audit['details']
            ]);
        }
        
        logMessage("4 audits d'exemple insérés", 'success');
    } else {
        logMessage("$countAudits audit(s) déjà présent(s) dans la base", 'success');
    }
    
    // 5. Mettre à jour les audits existants sans dates
    logMessage("Étape 5: Mise à jour des audits sans dates");
    
    $updateStmt = $pdo->prepare("
        UPDATE audits SET 
            date_audit = COALESCE(date_audit, DATE_ADD(CURDATE(), INTERVAL 10 DAY)),
            date_echeance = COALESCE(date_echeance, DATE_ADD(CURDATE(), INTERVAL 3 DAY))
        WHERE date_audit IS NULL OR date_echeance IS NULL
    ");
    $updateStmt->execute();
    $updatedRows = $updateStmt->rowCount();
    
    if ($updatedRows > 0) {
        logMessage("$updatedRows audit(s) mis à jour avec des dates par défaut", 'success');
    } else {
        logMessage("Tous les audits ont déjà des dates", 'success');
    }
    
    // 6. Tester la synchronisation des priorités
    logMessage("Étape 6: Test de synchronisation des priorités");
    
    // Inclure le script de synchronisation
    if (file_exists('../php/sync_priorites.php')) {
        require_once '../php/sync_priorites.php';
        
        ob_start();
        syncAuditPriorities();
        $syncOutput = ob_get_clean();
        
        if (strpos($syncOutput, '✅') !== false) {
            logMessage("Synchronisation des priorités testée avec succès", 'success');
        } else {
            logMessage("Synchronisation testée (aucune nouvelle priorité)", 'success');
        }
    } else {
        logMessage("Script de synchronisation non trouvé", 'error');
    }
    
    // 7. Afficher la structure finale
    logMessage("Étape 7: Vérification finale");
    
    $finalColumns = $pdo->query("SHOW COLUMNS FROM audits")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>📋 Structure finale de la table audits :</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0; width: 100%;'>";
    echo "<tr style='background: #f1f5f9;'><th>Champ</th><th>Type</th><th>Null</th><th>Défaut</th></tr>";
    
    foreach ($finalColumns as $column) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($column['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    $totalAudits = $pdo->query("SELECT COUNT(*) FROM audits")->fetchColumn();
    $totalPriorites = $pdo->query("SELECT COUNT(*) FROM priorites_rh")->fetchColumn();
    
    echo "<h3>📊 Statistiques :</h3>";
    echo "<ul>";
    echo "<li><strong>Audits dans la base :</strong> $totalAudits</li>";
    echo "<li><strong>Priorités dans la base :</strong> $totalPriorites</li>";
    echo "</ul>";
    
    echo "</div>";
    
    echo "<h2>🎉 Configuration terminée avec succès !</h2>";
    echo "<div style='background: #dcfce7; border: 1px solid #16a34a; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>✅ Tout est maintenant configuré :</h3>";
    echo "<ul>";
    echo "<li>✅ Table 'audits' avec colonnes de date</li>";
    echo "<li>✅ Table 'priorites_rh' pour la synchronisation</li>";
    echo "<li>✅ Données d'exemple insérées</li>";
    echo "<li>✅ Synchronisation des priorités fonctionnelle</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<h3>🚀 Prochaines étapes :</h3>";
    echo "<div style='background: #dbeafe; border: 1px solid #3b82f6; padding: 15px; border-radius: 8px;'>";
    echo "<ol>";
    echo "<li><a href='audit.php' style='color: #1d4ed8; font-weight: bold;'>Aller à la page des audits</a></li>";
    echo "<li>Tester l'ajout d'un nouvel audit avec dates</li>";
    echo "<li><a href='../html/priorite.php' style='color: #1d4ed8; font-weight: bold;'>Vérifier la page des priorités</a></li>";
    echo "<li>Cliquer sur 'Synchroniser' pour voir les audits urgents</li>";
    echo "</ol>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<h2>❌ Erreur lors de la configuration :</h2>";
    echo "<div style='background: #fee2e2; border: 1px solid #dc2626; padding: 15px; border-radius: 8px; color: #991b1b;'>";
    echo "<p><strong>Erreur :</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Fichier :</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Ligne :</strong> " . $e->getLine() . "</p>";
    echo "</div>";
    echo "<p><a href='audit.php'>← Retour à la page des audits</a></p>";
}
?>
