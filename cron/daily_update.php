<?php
// Script de mise à jour quotidienne automatique
// Combine la récupération d'actualités et la mise à jour des données

echo "🌅 Mise à jour quotidienne COMPLÈTE - " . date('Y-m-d H:i:s') . "\n";
echo "================================================\n";

// 1. Récupération des actualités internationales
echo "1️⃣ Actualités internationales RH...\n";
include __DIR__ . '/fetch_hr_news.php';
echo "\n";

// 2. Récupération des actualités françaises
echo "2️⃣ Actualités françaises RH...\n";
include __DIR__ . '/fetch_french_hr_news.php';
echo "\n";

// 3. Mise à jour des actualités juridiques
echo "3️⃣ Actualités juridiques françaises...\n";
include __DIR__ . '/fetch_legal_updates.php';
echo "\n";

// 4. Mise à jour complète de tout le contenu
echo "4️⃣ Rotation complète du contenu...\n";
include __DIR__ . '/update_all_content.php';
echo "\n";

// 3. Mise à jour des citations inspirantes
echo "3️⃣ Mise à jour des citations...\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=rhgpc;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Nouvelles citations à ajouter périodiquement
    $newCitations = [
        [
            'texte' => 'L\'avenir du travail se construit aujourd\'hui avec l\'intelligence artificielle',
            'source' => 'Tendances RH 2025'
        ],
        [
            'texte' => '73% des entreprises investissent dans le bien-être mental de leurs employés',
            'source' => 'Baromètre RH France'
        ],
        [
            'texte' => 'La formation continue est le pilier de l\'employabilité future',
            'source' => 'Observatoire des Compétences'
        ],
        [
            'texte' => 'Le recrutement inclusif améliore la performance de 25%',
            'source' => 'Étude Diversité & Performance'
        ]
    ];
    
    // Ajouter une nouvelle citation aléatoirement
    if (rand(1, 3) == 1) { // 33% de chance
        $randomCitation = $newCitations[array_rand($newCitations)];
        
        $checkStmt = $pdo->prepare("SELECT id FROM citations_inspirantes WHERE texte = ?");
        $checkStmt->execute([$randomCitation['texte']]);
        
        if ($checkStmt->rowCount() == 0) {
            $insertStmt = $pdo->prepare("INSERT INTO citations_inspirantes (texte, source, actif) VALUES (?, ?, TRUE)");
            $insertStmt->execute([$randomCitation['texte'], $randomCitation['source']]);
            echo "✅ Nouvelle citation ajoutée\n";
        }
    }
    
    echo "\n";
    
    // 4. Mise à jour des tendances
    echo "4️⃣ Mise à jour des tendances...\n";
    
    // Mettre à jour les statistiques des tendances existantes
    $updateTrends = [
        'Intelligence Artificielle en RH' => ['+67% d\'adoption', 'ROI: +42%'],
        'Bien-être mental au travail' => ['+80% d\'intérêt', 'Budget: +27%'],
        'Travail hybride' => ['87% d\'entreprises', 'Satisfaction: 94%'],
        'People Analytics' => ['+47% d\'adoption', 'Précision: +62%']
    ];
    
    foreach ($updateTrends as $titre => $stats) {
        $updateStmt = $pdo->prepare("UPDATE tendances_moment SET stat1 = ?, stat2 = ? WHERE titre = ?");
        $updateStmt->execute([$stats[0], $stats[1], $titre]);
    }
    
    echo "✅ Statistiques des tendances mises à jour\n";
    echo "\n";
    
    // 5. Statistiques finales
    echo "5️⃣ Statistiques finales...\n";
    
    $tables = ['articles_rh', 'citations_inspirantes', 'bonnes_pratiques', 'tendances_moment', 'mises_a_jour_juridiques'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table WHERE actif = TRUE");
        $count = $stmt->fetch()['count'];
        echo "📊 $table: $count éléments actifs\n";
    }
    
    // Articles récents
    $recentStmt = $pdo->query("SELECT COUNT(*) as count FROM articles_rh WHERE date_publication >= CURDATE() - INTERVAL 7 DAYS");
    $recentCount = $recentStmt->fetch()['count'];
    echo "📰 Articles de la semaine: $recentCount\n";
    
    echo "\n✅ Mise à jour quotidienne terminée avec succès!\n";
    echo "📅 Prochaine exécution: demain à " . date('H:i') . "\n";
    
    // Log global
    $logEntry = date('Y-m-d H:i:s') . " - Mise à jour quotidienne terminée - $recentCount articles récents\n";
    file_put_contents(__DIR__ . '/daily_log.txt', $logEntry, FILE_APPEND);
    
} catch (Exception $e) {
    echo "❌ Erreur lors de la mise à jour: " . $e->getMessage() . "\n";
}

echo "================================================\n";
?>
