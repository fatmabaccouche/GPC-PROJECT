<?php
// Script de récupération automatique des actualités RH
// À exécuter quotidiennement via CRON

set_time_limit(300); // 5 minutes max
ini_set('user_agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');

// Configuration de la base de données
$host = 'localhost';
$dbname = 'rhgpc';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "🔄 Début de la récupération des actualités RH - " . date('Y-m-d H:i:s') . "\n";
    
    // Sources RSS et actualités
    $sources = [
        [
            'name' => 'HR Bartender',
            'url' => 'https://www.hrbartender.com/feed/',
            'site_url' => 'https://www.hrbartender.com'
        ],
        [
            'name' => 'SHRM',
            'url' => 'https://www.shrm.org/resourcesandtools/hr-topics/pages/cms-rss.aspx',
            'site_url' => 'https://www.shrm.org'
        ],
        [
            'name' => 'HR Dive',
            'url' => 'https://www.hrdive.com/feeds/',
            'site_url' => 'https://www.hrdive.com'
        ]
    ];
    
    $totalAdded = 0;
    
    foreach ($sources as $source) {
        echo "📡 Récupération depuis {$source['name']}...\n";
        
        try {
            // Récupérer le flux RSS
            $rssContent = @file_get_contents($source['url']);
            
            if ($rssContent === false) {
                echo "❌ Impossible de récupérer le flux RSS de {$source['name']}\n";
                continue;
            }
            
            // Parser le XML
            $xml = @simplexml_load_string($rssContent);
            
            if ($xml === false) {
                echo "❌ Impossible de parser le XML de {$source['name']}\n";
                continue;
            }
            
            $items = [];
            
            // Traiter selon le format RSS
            if (isset($xml->channel->item)) {
                $items = $xml->channel->item;
            } elseif (isset($xml->item)) {
                $items = $xml->item;
            } elseif (isset($xml->entry)) {
                $items = $xml->entry; // Format Atom
            }
            
            $addedFromSource = 0;
            
            foreach ($items as $item) {
                // Extraire les données selon le format
                $title = '';
                $description = '';
                $link = '';
                $pubDate = '';
                
                if (isset($item->title)) {
                    $title = (string)$item->title;
                }
                
                if (isset($item->description)) {
                    $description = (string)$item->description;
                } elseif (isset($item->summary)) {
                    $description = (string)$item->summary;
                }
                
                if (isset($item->link)) {
                    $link = (string)$item->link;
                } elseif (isset($item->id)) {
                    $link = (string)$item->id;
                }
                
                if (isset($item->pubDate)) {
                    $pubDate = (string)$item->pubDate;
                } elseif (isset($item->published)) {
                    $pubDate = (string)$item->published;
                }
                
                // Nettoyer et valider les données
                $title = trim(strip_tags($title));
                $description = trim(strip_tags($description));
                $link = trim($link);
                
                if (empty($title) || empty($description)) {
                    continue;
                }
                
                // Limiter la longueur de la description
                if (strlen($description) > 300) {
                    $description = substr($description, 0, 297) . '...';
                }
                
                // Convertir la date
                $datePublication = date('Y-m-d');
                if (!empty($pubDate)) {
                    $timestamp = strtotime($pubDate);
                    if ($timestamp !== false) {
                        $datePublication = date('Y-m-d', $timestamp);
                    }
                }
                
                // Vérifier si l'article existe déjà
                $checkStmt = $pdo->prepare("SELECT id FROM articles_rh WHERE titre = ? AND source = ?");
                $checkStmt->execute([$title, $source['name']]);
                
                if ($checkStmt->rowCount() == 0) {
                    // Insérer le nouvel article
                    $insertStmt = $pdo->prepare("
                        INSERT INTO articles_rh (titre, source, extrait, url, date_publication, actif) 
                        VALUES (?, ?, ?, ?, ?, TRUE)
                    ");
                    
                    $insertStmt->execute([
                        $title,
                        $source['name'],
                        $description,
                        $link ?: $source['site_url'],
                        $datePublication
                    ]);
                    
                    $addedFromSource++;
                    $totalAdded++;
                    
                    echo "✅ Ajouté: " . substr($title, 0, 50) . "...\n";
                }
                
                // Limiter à 5 articles par source pour éviter la surcharge
                if ($addedFromSource >= 5) {
                    break;
                }
            }
            
            echo "📊 {$source['name']}: $addedFromSource nouveaux articles\n";
            
        } catch (Exception $e) {
            echo "❌ Erreur avec {$source['name']}: " . $e->getMessage() . "\n";
        }
        
        // Pause entre les sources
        sleep(2);
    }
    
    // Nettoyer les anciens articles (garder seulement les 50 plus récents par source)
    echo "🧹 Nettoyage des anciens articles...\n";
    
    foreach ($sources as $source) {
        $cleanupStmt = $pdo->prepare("
            DELETE FROM articles_rh 
            WHERE source = ? 
            AND id NOT IN (
                SELECT id FROM (
                    SELECT id FROM articles_rh 
                    WHERE source = ? 
                    ORDER BY date_publication DESC, id DESC 
                    LIMIT 50
                ) as keep_articles
            )
        ");
        $cleanupStmt->execute([$source['name'], $source['name']]);
        
        $deleted = $cleanupStmt->rowCount();
        if ($deleted > 0) {
            echo "🗑️ Supprimé $deleted anciens articles de {$source['name']}\n";
        }
    }
    
    echo "✅ Récupération terminée: $totalAdded nouveaux articles ajoutés\n";
    echo "📅 Prochaine exécution: demain à la même heure\n";
    
    // Log dans un fichier
    $logEntry = date('Y-m-d H:i:s') . " - $totalAdded nouveaux articles récupérés\n";
    file_put_contents(__DIR__ . '/fetch_log.txt', $logEntry, FILE_APPEND);
    
} catch (PDOException $e) {
    echo "❌ Erreur de base de données: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "❌ Erreur générale: " . $e->getMessage() . "\n";
}
?>
