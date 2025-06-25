<?php
/**
 * Script de synchronisation automatique quotidienne
 * À exécuter via cron job chaque matin à 8h00
 * 
 * Cron job suggéré:
 * 0 8 * * * /usr/bin/php /path/to/your/project/cron/sync_daily.php
 */

// Inclure le script de synchronisation
require_once '../php/sync_priorites.php';

// Log de démarrage
$logFile = __DIR__ . '/sync_log.txt';
$timestamp = date('Y-m-d H:i:s');

file_put_contents($logFile, "\n=== SYNCHRONISATION AUTOMATIQUE ===\n", FILE_APPEND);
file_put_contents($logFile, "Début: $timestamp\n", FILE_APPEND);

try {
    // Capturer la sortie de la synchronisation
    ob_start();
    syncAllPriorities();
    $output = ob_get_clean();
    
    // Enregistrer dans le log
    file_put_contents($logFile, $output, FILE_APPEND);
    file_put_contents($logFile, "Fin: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
    file_put_contents($logFile, "Statut: SUCCÈS\n", FILE_APPEND);
    
    echo "✅ Synchronisation automatique terminée avec succès\n";
    
} catch (Exception $e) {
    $error = "❌ ERREUR: " . $e->getMessage() . "\n";
    file_put_contents($logFile, $error, FILE_APPEND);
    file_put_contents($logFile, "Statut: ÉCHEC\n", FILE_APPEND);
    
    echo $error;
    exit(1);
}
?>
