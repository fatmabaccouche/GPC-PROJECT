<?php
require '../php/db.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {
    die('ID du document manquant');
}

try {
    // Récupérer les informations du document
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$document) {
        die('Document non trouvé');
    }
    
    $cheminFichier = '../uploads/documents/' . $document['nom_fichier'];
    
    // Vérifier que le fichier existe
    if (!file_exists($cheminFichier)) {
        die('Fichier non trouvé sur le serveur');
    }
    
    // Déterminer le type MIME à partir de l'extension du fichier
    $extension = strtolower(pathinfo($document['nom_fichier'], PATHINFO_EXTENSION));
    
    $mimeTypes = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'txt' => 'text/plain',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif'
    ];
    
    $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
    
    // Définir les en-têtes pour le téléchargement
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . $document['nom_fichier'] . '"');
    header('Content-Length: ' . filesize($cheminFichier));
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    // Lire et envoyer le fichier
    readfile($cheminFichier);
    exit;
    
} catch (Exception $e) {
    die('Erreur lors du téléchargement: ' . $e->getMessage());
}
?>
