<?php
// Script pour créer les tables nécessaires pour Tendances RH

$host = 'localhost';
$dbname = 'rhgpc';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Création des tables Tendances RH</h2>";
    
    // Table articles_rh
    $sql1 = "CREATE TABLE IF NOT EXISTS articles_rh (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        source VARCHAR(100) NOT NULL,
        extrait TEXT NOT NULL,
        url VARCHAR(500) NOT NULL,
        date_publication DATE NOT NULL,
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql1);
    echo "<p style='color: green;'>✅ Table articles_rh créée</p>";
    
    // Table citations_inspirantes
    $sql2 = "CREATE TABLE IF NOT EXISTS citations_inspirantes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        texte TEXT NOT NULL,
        source VARCHAR(255) NOT NULL,
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql2);
    echo "<p style='color: green;'>✅ Table citations_inspirantes créée</p>";
    
    // Table bonnes_pratiques
    $sql3 = "CREATE TABLE IF NOT EXISTS bonnes_pratiques (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        ordre_affichage INT DEFAULT 0,
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql3);
    echo "<p style='color: green;'>✅ Table bonnes_pratiques créée</p>";
    
    // Table tendances_moment
    $sql4 = "CREATE TABLE IF NOT EXISTS tendances_moment (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        badge_type ENUM('hot', 'rising', 'stable') DEFAULT 'stable',
        badge_text VARCHAR(50) NOT NULL,
        stat1 VARCHAR(100),
        stat2 VARCHAR(100),
        ordre_affichage INT DEFAULT 0,
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql4);
    echo "<p style='color: green;'>✅ Table tendances_moment créée</p>";
    
    // Table mises_a_jour_juridiques
    $sql5 = "CREATE TABLE IF NOT EXISTS mises_a_jour_juridiques (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        date_maj VARCHAR(50) NOT NULL,
        description TEXT NOT NULL,
        details TEXT,
        source VARCHAR(255),
        source_url VARCHAR(500),
        urgence BOOLEAN DEFAULT FALSE,
        actif BOOLEAN DEFAULT TRUE,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql5);
    echo "<p style='color: green;'>✅ Table mises_a_jour_juridiques créée</p>";
    
    // Insérer des données de test
    echo "<h3>Insertion des données de test...</h3>";
    
    // Articles de test
    $articles = [
        ['5 Tendances RH qui transforment le workplace en 2024', 'HR Bartender', 'Découvrez les innovations qui redéfinissent l\'expérience employé et l\'efficacité RH.', 'https://www.hrbartender.com/', '2024-12-15'],
        ['L\'art du feedback constructif : guide pratique', 'HR Bartender', 'Comment donner un feedback efficace qui motive et fait progresser vos équipes.', 'https://www.hrbartender.com/', '2024-12-12'],
        ['IA en RH : opportunités et défis éthiques', 'HR Dive', 'Comment intégrer l\'intelligence artificielle tout en préservant l\'humain.', 'https://www.hrdive.com/', '2024-12-13']
    ];
    
    foreach ($articles as $article) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO articles_rh (titre, source, extrait, url, date_publication) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute($article);
    }
    echo "<p style='color: green;'>✅ Articles de test ajoutés</p>";
    
    // Citations de test
    $citations = [
        ['85% des emplois de 2030 n\'existent pas encore aujourd\'hui', 'World Economic Forum'],
        ['Les entreprises avec des employés engagés sont 23% plus rentables', 'Gallup State of the Workplace'],
        ['78% des RH considèrent l\'IA comme prioritaire pour 2025', 'Deloitte Human Capital Trends']
    ];
    
    foreach ($citations as $citation) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO citations_inspirantes (texte, source) VALUES (?, ?)");
        $stmt->execute($citation);
    }
    echo "<p style='color: green;'>✅ Citations de test ajoutées</p>";
    
    // Bonnes pratiques de test
    $pratiques = [
        ['Encourager le feedback régulier', 'Mettre en place des entretiens de suivi mensuels pour maintenir l\'engagement des équipes.', 1],
        ['Former à la gestion du stress', 'Proposer des ateliers de bien-être et de gestion du stress pour prévenir le burnout.', 2],
        ['Développer l\'autonomie', 'Donner plus de responsabilités et de liberté dans l\'organisation du travail.', 3]
    ];
    
    foreach ($pratiques as $pratique) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO bonnes_pratiques (titre, description, ordre_affichage) VALUES (?, ?, ?)");
        $stmt->execute($pratique);
    }
    echo "<p style='color: green;'>✅ Bonnes pratiques de test ajoutées</p>";
    
    // Tendances de test
    $tendances = [
        ['Intelligence Artificielle en RH', 'L\'IA révolutionne le recrutement, l\'analyse des performances et la gestion des talents.', 'hot', '🔥 Tendance', '+65% d\'adoption', 'ROI: +40%', 1],
        ['Bien-être mental au travail', 'Focus croissant sur la santé mentale et la prévention du burnout.', 'rising', '📈 En hausse', '+78% d\'intérêt', 'Budget: +25%', 2],
        ['Travail hybride', 'Le modèle hybride se stabilise comme nouvelle norme organisationnelle.', 'stable', '⚡ Stable', '85% d\'entreprises', 'Satisfaction: 92%', 3]
    ];
    
    foreach ($tendances as $tendance) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO tendances_moment (titre, description, badge_type, badge_text, stat1, stat2, ordre_affichage) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($tendance);
    }
    echo "<p style='color: green;'>✅ Tendances de test ajoutées</p>";
    
    // Mises à jour juridiques de test
    $juridiques = [
        ['Nouvelle réglementation sur le télétravail', 'Décembre 2024', 'Mise à jour des accords de télétravail : nouvelles obligations pour les employeurs concernant l\'équipement et la prise en charge des frais.', '', 'Code du travail', 'https://www.legifrance.gouv.fr/', 0],
        ['Index égalité professionnelle', 'Novembre 2024', 'Nouvelles modalités de calcul et de publication de l\'index égalité femmes-hommes pour 2025.', '', 'Décret 2024', 'https://www.legifrance.gouv.fr/', 0]
    ];
    
    foreach ($juridiques as $juridique) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO mises_a_jour_juridiques (titre, date_maj, description, details, source, source_url, urgence) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($juridique);
    }
    echo "<p style='color: green;'>✅ Mises à jour juridiques de test ajoutées</p>";
    
    echo "<h3 style='color: green;'>🎉 Installation terminée avec succès !</h3>";
    echo "<p><a href='../html/tendances-rh.php' style='color: #244e92; font-weight: bold;'>🔗 Tester la page Tendances RH</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Installation Tendances RH</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h2, h3 { color: #244e92; }
        p { margin: 10px 0; }
        a { color: #244e92; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <!-- Le contenu PHP s'affiche ici -->
</body>
</html>
