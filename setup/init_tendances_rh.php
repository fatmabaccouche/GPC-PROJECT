<?php
// Script d'initialisation pour les tables Tendances RH
// À exécuter une seule fois pour créer les tables et insérer les données

$host = 'localhost';
$dbname = 'rhgpc';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Initialisation des tables Tendances RH</h2>";
    
    // Lire et exécuter le fichier SQL
    $sqlFile = '../sql/tendances_rh.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        
        // Diviser en requêtes individuelles
        $queries = explode(';', $sql);
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                try {
                    $pdo->exec($query);
                    echo "<p style='color: green;'>✓ Requête exécutée avec succès</p>";
                } catch (PDOException $e) {
                    echo "<p style='color: orange;'>⚠ Requête ignorée (probablement déjà existante): " . substr($query, 0, 50) . "...</p>";
                }
            }
        }
        
        echo "<h3>Vérification des données</h3>";
        
        // Vérifier les données insérées
        $tables = ['articles_rh', 'mises_a_jour_juridiques', 'bonnes_pratiques', 'tendances_moment', 'citations_inspirantes'];
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch()['count'];
            echo "<p>📊 Table <strong>$table</strong>: $count enregistrements</p>";
        }
        
        echo "<h3 style='color: green;'>✅ Initialisation terminée avec succès !</h3>";
        echo "<p>Vous pouvez maintenant utiliser la page Tendances RH en mode dynamique.</p>";
        echo "<p><a href='../html/tendances-rh.php'>🔗 Accéder à la page Tendances RH</a></p>";
        
    } else {
        echo "<p style='color: red;'>❌ Fichier SQL non trouvé: $sqlFile</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur de connexion à la base de données: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Initialisation Tendances RH</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        h2 { color: #244e92; }
        p { margin: 10px 0; }
        a { color: #244e92; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <!-- Le contenu PHP s'affiche ici -->
</body>
</html>
