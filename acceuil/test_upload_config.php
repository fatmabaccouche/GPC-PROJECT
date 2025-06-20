<?php
// Test de configuration d'upload
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Configuration Upload</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .info { background: #f0f0f0; padding: 10px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Test de Configuration d'Upload</h1>
    
    <h2>Configuration PHP</h2>
    <div class="info">
        <strong>file_uploads:</strong> <?php echo ini_get('file_uploads') ? '<span class="success">Activé</span>' : '<span class="error">Désactivé</span>'; ?><br>
        <strong>upload_max_filesize:</strong> <?php echo ini_get('upload_max_filesize'); ?><br>
        <strong>post_max_size:</strong> <?php echo ini_get('post_max_size'); ?><br>
        <strong>max_file_uploads:</strong> <?php echo ini_get('max_file_uploads'); ?><br>
        <strong>upload_tmp_dir:</strong> <?php echo ini_get('upload_tmp_dir') ?: 'Défaut système'; ?><br>
        <strong>max_execution_time:</strong> <?php echo ini_get('max_execution_time'); ?> secondes<br>
        <strong>memory_limit:</strong> <?php echo ini_get('memory_limit'); ?>
    </div>
    
    <h2>Test du dossier d'upload</h2>
    <?php
    $uploadDir = '../uploads/documents/';
    
    echo "<div class='info'>";
    echo "<strong>Chemin:</strong> " . realpath($uploadDir) . "<br>";
    
    if (!is_dir($uploadDir)) {
        echo "<span class='error'>❌ Le dossier n'existe pas</span><br>";
        echo "Tentative de création...<br>";
        if (mkdir($uploadDir, 0777, true)) {
            echo "<span class='success'>✅ Dossier créé avec succès</span><br>";
        } else {
            echo "<span class='error'>❌ Impossible de créer le dossier</span><br>";
        }
    } else {
        echo "<span class='success'>✅ Le dossier existe</span><br>";
    }
    
    if (is_dir($uploadDir)) {
        if (is_writable($uploadDir)) {
            echo "<span class='success'>✅ Le dossier est accessible en écriture</span><br>";
        } else {
            echo "<span class='error'>❌ Le dossier n'est pas accessible en écriture</span><br>";
        }
        
        if (is_readable($uploadDir)) {
            echo "<span class='success'>✅ Le dossier est accessible en lecture</span><br>";
        } else {
            echo "<span class='error'>❌ Le dossier n'est pas accessible en lecture</span><br>";
        }
        
        $perms = substr(sprintf('%o', fileperms($uploadDir)), -4);
        echo "<strong>Permissions:</strong> $perms<br>";
    }
    echo "</div>";
    ?>
    
    <h2>Test d'upload simple</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_file'])) {
        echo "<h3>Résultat du test:</h3>";
        echo "<div class='info'>";
        
        $file = $_FILES['test_file'];
        echo "<strong>Nom original:</strong> " . htmlspecialchars($file['name']) . "<br>";
        echo "<strong>Taille:</strong> " . $file['size'] . " octets<br>";
        echo "<strong>Type MIME:</strong> " . $file['type'] . "<br>";
        echo "<strong>Fichier temporaire:</strong> " . $file['tmp_name'] . "<br>";
        echo "<strong>Code d'erreur:</strong> " . $file['error'] . "<br>";
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $testFileName = 'test_' . uniqid() . '_' . $file['name'];
            $testPath = $uploadDir . $testFileName;
            
            if (move_uploaded_file($file['tmp_name'], $testPath)) {
                echo "<span class='success'>✅ Upload réussi!</span><br>";
                echo "<strong>Fichier sauvé:</strong> $testPath<br>";
                
                // Nettoyer le fichier de test
                if (file_exists($testPath)) {
                    unlink($testPath);
                    echo "<span class='info'>🗑️ Fichier de test supprimé</span><br>";
                }
            } else {
                echo "<span class='error'>❌ Échec de l'upload</span><br>";
            }
        } else {
            $errors = [
                UPLOAD_ERR_INI_SIZE => 'Fichier trop volumineux (limite serveur)',
                UPLOAD_ERR_FORM_SIZE => 'Fichier trop volumineux (limite formulaire)',
                UPLOAD_ERR_PARTIAL => 'Upload partiel',
                UPLOAD_ERR_NO_FILE => 'Aucun fichier',
                UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
                UPLOAD_ERR_CANT_WRITE => 'Impossible d\'écrire',
                UPLOAD_ERR_EXTENSION => 'Extension PHP bloque l\'upload'
            ];
            
            $errorMsg = $errors[$file['error']] ?? 'Erreur inconnue';
            echo "<span class='error'>❌ Erreur: $errorMsg</span><br>";
        }
        
        echo "</div>";
    }
    ?>
    
    <form method="POST" enctype="multipart/form-data">
        <label for="test_file">Sélectionner un fichier de test:</label><br>
        <input type="file" name="test_file" id="test_file" required><br><br>
        <button type="submit">Tester l'upload</button>
    </form>
    
    <p><a href="documents.php">← Retour à la page documents</a></p>
</body>
</html>
