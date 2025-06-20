<?php
// Test de la connexion et de la table documents
header('Content-Type: application/json');

try {
    require 'db.php';
    
    // Test de connexion
    echo "Connexion à la base de données : OK\n";
    
    // Test de la table documents
    $stmt = $pdo->query("DESCRIBE documents");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Structure de la table documents :\n";
    foreach ($columns as $column) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ")\n";
    }
    
    // Test de récupération des documents
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM documents");
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nNombre de documents dans la table : " . $count['count'] . "\n";
    
    // Afficher les documents existants
    $stmt = $pdo->query("SELECT id, titre, categorie, type FROM documents ORDER BY id DESC LIMIT 5");
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nDerniers documents :\n";
    foreach ($documents as $doc) {
        echo "- ID: " . $doc['id'] . ", Titre: " . $doc['titre'] . ", Catégorie: " . $doc['categorie'] . "\n";
    }
    
    // Test du dossier d'upload
    $uploadDir = '../uploads/documents/';
    if (is_dir($uploadDir)) {
        echo "\nDossier d'upload : OK (" . $uploadDir . ")\n";
        if (is_writable($uploadDir)) {
            echo "Dossier d'upload : Écriture autorisée\n";
        } else {
            echo "Dossier d'upload : ERREUR - Écriture non autorisée\n";
        }
    } else {
        echo "\nDossier d'upload : ERREUR - Dossier non trouvé (" . $uploadDir . ")\n";
        echo "Création du dossier...\n";
        if (mkdir($uploadDir, 0777, true)) {
            echo "Dossier créé avec succès\n";
        } else {
            echo "Erreur lors de la création du dossier\n";
        }
    }
    
} catch (Exception $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
?>
