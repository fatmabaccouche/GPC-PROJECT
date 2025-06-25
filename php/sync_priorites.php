<?php
require_once 'db.php';

/**
 * Script de synchronisation automatique des priorités
 * Ajoute automatiquement les tâches urgentes des différents modules
 */

function syncAuditPriorities() {
    global $pdo;

    try {
        // Récupérer les audits avec des dates d'échéance proches (dans les 7 prochains jours)
        // et qui ne sont pas encore terminés
        $sql = "SELECT * FROM audits
                WHERE date_echeance IS NOT NULL
                AND date_echeance >= CURDATE()
                AND date_echeance <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                AND statut != 'Terminé'";

        $stmt = $pdo->query($sql);
        $audits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($audits as $audit) {
            // Vérifier si cette tâche existe déjà dans les priorités
            $checkSql = "SELECT id FROM priorites_rh
                        WHERE source_module = 'audit'
                        AND id_source = ?
                        AND statut = 'en attente'";

            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$audit['id']]);

            if ($checkStmt->rowCount() == 0) {
                // Calculer l'urgence selon la date d'échéance
                $daysUntil = (strtotime($audit['date_echeance']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);

                $urgenceText = "";
                if ($daysUntil <= 1) {
                    $urgenceText = "URGENT - ";
                } elseif ($daysUntil <= 3) {
                    $urgenceText = "IMPORTANT - ";
                }

                // Ajouter à la table des priorités
                $insertSql = "INSERT INTO priorites_rh (source_module, id_source, titre, description, statut)
                             VALUES (?, ?, ?, ?, ?)";

                $titre = $urgenceText . "Terminer l'audit: " . $audit['titre'];
                $description = "À terminer avant le " . date('d/m/Y', strtotime($audit['date_echeance'])) .
                              " - " . $audit['description'] .
                              " (Audit prévu le " . date('d/m/Y', strtotime($audit['date_audit'])) . ")";

                $insertStmt = $pdo->prepare($insertSql);
                $insertStmt->execute([
                    'audit',
                    $audit['id'],
                    $titre,
                    $description,
                    'en attente'
                ]);

                echo "✅ Audit ajouté aux priorités: " . $audit['titre'] . " (échéance: " . date('d/m/Y', strtotime($audit['date_echeance'])) . ")\n";
            }
        }

    } catch (Exception $e) {
        echo "❌ Erreur lors de la synchronisation des audits: " . $e->getMessage() . "\n";
    }
}

function syncFormationPriorities() {
    global $pdo;
    
    try {
        // Récupérer les formations avec des dates proches (dans les 5 prochains jours)
        $sql = "SELECT * FROM formation 
                WHERE date_formation >= CURDATE() 
                AND date_formation <= DATE_ADD(CURDATE(), INTERVAL 5 DAY)
                AND statut != 'Terminée'";
        
        $stmt = $pdo->query($sql);
        $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($formations as $formation) {
            // Vérifier si cette tâche existe déjà
            $checkSql = "SELECT id FROM priorites_rh 
                        WHERE source_module = 'formation' 
                        AND id_source = ? 
                        AND statut = 'en attente'";
            
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$formation['id']]);
            
            if ($checkStmt->rowCount() == 0) {
                $daysUntil = (strtotime($formation['date_formation']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                
                $urgenceText = "";
                if ($daysUntil <= 1) {
                    $urgenceText = "URGENT - ";
                } elseif ($daysUntil <= 2) {
                    $urgenceText = "IMPORTANT - ";
                }
                
                $titre = $urgenceText . "Préparer la formation: " . $formation['nom_formation'];
                $description = "Formation prévue le " . date('d/m/Y', strtotime($formation['date_formation'])) . 
                              " - Vérifier matériel et participants";
                
                $insertSql = "INSERT INTO priorites_rh (source_module, id_source, titre, description, statut) 
                             VALUES (?, ?, ?, ?, ?)";
                
                $insertStmt = $pdo->prepare($insertSql);
                $insertStmt->execute([
                    'formation',
                    $formation['id'],
                    $titre,
                    $description,
                    'en attente'
                ]);
                
                echo "✅ Formation ajoutée aux priorités: " . $formation['nom_formation'] . "\n";
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur lors de la synchronisation des formations: " . $e->getMessage() . "\n";
    }
}

function syncEvenementPriorities() {
    global $pdo;
    
    try {
        // Récupérer les événements avec des dates proches (dans les 3 prochains jours)
        $sql = "SELECT * FROM evenement 
                WHERE date_evenement >= CURDATE() 
                AND date_evenement <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
                AND statut != 'Terminé'";
        
        $stmt = $pdo->query($sql);
        $evenements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($evenements as $evenement) {
            $checkSql = "SELECT id FROM priorites_rh 
                        WHERE source_module = 'evenement' 
                        AND id_source = ? 
                        AND statut = 'en attente'";
            
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$evenement['id']]);
            
            if ($checkStmt->rowCount() == 0) {
                $daysUntil = (strtotime($evenement['date_evenement']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                
                $urgenceText = "";
                if ($daysUntil <= 1) {
                    $urgenceText = "URGENT - ";
                }
                
                $titre = $urgenceText . "Préparer l'événement: " . $evenement['nom_evenement'];
                $description = "Événement prévu le " . date('d/m/Y', strtotime($evenement['date_evenement'])) . 
                              " - Finaliser l'organisation";
                
                $insertSql = "INSERT INTO priorites_rh (source_module, id_source, titre, description, statut) 
                             VALUES (?, ?, ?, ?, ?)";
                
                $insertStmt = $pdo->prepare($insertSql);
                $insertStmt->execute([
                    'evenement',
                    $evenement['id'],
                    $titre,
                    $description,
                    'en attente'
                ]);
                
                echo "✅ Événement ajouté aux priorités: " . $evenement['nom_evenement'] . "\n";
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur lors de la synchronisation des événements: " . $e->getMessage() . "\n";
    }
}

function cleanCompletedPriorities() {
    global $pdo;
    
    try {
        // Supprimer les priorités des audits/formations/événements qui sont maintenant terminés
        $sql = "DELETE p FROM priorites_rh p
                LEFT JOIN audits a ON (p.source_module = 'audit' AND p.id_source = a.id)
                LEFT JOIN formation f ON (p.source_module = 'formation' AND p.id_source = f.id)
                LEFT JOIN evenement e ON (p.source_module = 'evenement' AND p.id_source = e.id)
                WHERE (a.statut = 'Terminé' OR f.statut = 'Terminée' OR e.statut = 'Terminé')
                AND p.source_module IN ('audit', 'formation', 'evenement')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        
        $deletedCount = $stmt->rowCount();
        if ($deletedCount > 0) {
            echo "🧹 $deletedCount priorité(s) nettoyée(s) (tâches terminées)\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Erreur lors du nettoyage: " . $e->getMessage() . "\n";
    }
}

// Fonction principale de synchronisation
function syncAllPriorities() {
    echo "🔄 Début de la synchronisation des priorités...\n";
    echo "📅 " . date('Y-m-d H:i:s') . "\n\n";
    
    syncAuditPriorities();
    syncFormationPriorities();
    syncEvenementPriorities();
    cleanCompletedPriorities();
    
    echo "\n✅ Synchronisation terminée !\n";
}

// Exécuter la synchronisation si le script est appelé directement
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    syncAllPriorities();
}
?>
