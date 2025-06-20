<?php
// Test simple d'ajout de document
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Test d'ajout de document</h2>";
    echo "<h3>Données POST reçues :</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "<h3>Fichiers reçus :</h3>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    // Test de l'API
    echo "<h3>Test de l'API :</h3>";
    
    // Simuler l'appel à l'API
    $_POST['action'] = 'add';
    
    try {
        require 'documents_api.php';
    } catch (Exception $e) {
        echo "Erreur : " . $e->getMessage();
    }
    
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Ajout Document</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 500px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; margin-top: 15px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Test d'ajout de document</h1>
    
    <form method="POST" enctype="multipart/form-data">
        <label for="titre">Titre *</label>
        <input type="text" name="titre" id="titre" value="Document de test" required>
        
        <label for="categorie">Catégorie *</label>
        <select name="categorie" id="categorie" required>
            <option value="">Sélectionner une catégorie</option>
            <option value="recrutement">Recrutement</option>
            <option value="formation">Formation</option>
            <option value="paie">Paie</option>
            <option value="teletravail">Télétravail</option>
            <option value="procedures">Procédures</option>
            <option value="autre">Autre</option>
        </select>
        
        <label for="type">Type de fichier *</label>
        <select name="type" id="type" required>
            <option value="">Sélectionner un type</option>
            <option value="pdf">PDF</option>
            <option value="word">Word</option>
            <option value="excel">Excel</option>
            <option value="autre">Autre</option>
        </select>
        
        <label for="description">Description</label>
        <textarea name="description" id="description">Ceci est un document de test</textarea>
        
        <label for="fichier">Fichier *</label>
        <input type="file" name="fichier" id="fichier" required>
        
        <button type="submit">Tester l'ajout</button>
    </form>
    
    <p><a href="documents.php">← Retour à la page documents</a></p>
</body>
</html>
