<?php
header('Content-Type: application/json');
require '../php/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            listDocuments();
            break;
        case 'add':
            addDocument();
            break;
        case 'edit':
            editDocument();
            break;
        case 'delete':
            deleteDocument();
            break;
        case 'get':
            getDocument();
            break;
        default:
            throw new Exception("Action non valide");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function listDocuments() {
    global $pdo;
    
    $categorie = $_GET['categorie'] ?? 'all';
    $search = $_GET['search'] ?? '';
    
    $sql = "SELECT * FROM documents WHERE 1=1";
    $params = [];
    
    if ($categorie !== 'all') {
        $sql .= " AND categorie = ?";
        $params[] = $categorie;
    }
    
    if (!empty($search)) {
        $sql .= " AND (titre LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $sql .= " ORDER BY id DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'documents' => $documents]);
}

function addDocument() {
    global $pdo;

    // Protection contre les soumissions multiples avec session
    session_start();
    $timestamp = $_POST['timestamp'] ?? '';
    $sessionKey = 'last_document_submission';

    if (isset($_SESSION[$sessionKey]) && $_SESSION[$sessionKey] === $timestamp) {
        throw new Exception("Document déjà en cours de traitement");
    }

    $_SESSION[$sessionKey] = $timestamp;

    // Récupération des données (sans validation obligatoire)
    $titre = trim($_POST['titre'] ?? '');
    $categorie = $_POST['categorie'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = trim($_POST['description'] ?? '');

    // Log pour débogage
    error_log("Données reçues - Titre: '$titre', Catégorie: '$categorie', Type: '$type'");

    // Valeurs par défaut si vides
    if (empty($titre)) {
        $titre = 'Document sans titre';
    }
    if (empty($categorie)) {
        $categorie = 'autre';
    }
    if (empty($type)) {
        $type = 'autre';
    }

    // Vérifier s'il n'y a pas déjà un document avec le même titre récemment ajouté (protection contre les doublons)
    $stmt = $pdo->prepare("SELECT id, nom_fichier FROM documents WHERE titre = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$titre]);
    $existingDoc = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingDoc) {
        // Vérifier si c'est vraiment un doublon récent (même titre + même taille de fichier)
        if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
            $fileSize = $_FILES['fichier']['size'];
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE titre = ? AND taille_fichier = ?");
            $stmt->execute([$titre, $fileSize]);
            $duplicateCount = $stmt->fetchColumn();

            if ($duplicateCount > 0) {
                throw new Exception("Un document avec le même titre et la même taille existe déjà");
            }
        }
    }
    
    // Gestion de l'upload de fichier (optionnel)
    $nomFichier = '';
    $tailleFichier = 0;

    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['fichier'];
        $uploadDir = '../uploads/documents/';

        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                throw new Exception("Impossible de créer le dossier d'upload");
            }
        }

        // Vérifier que le dossier est accessible en écriture
        if (!is_writable($uploadDir)) {
            throw new Exception("Le dossier d'upload n'est pas accessible en écriture");
        }

        // Générer un nom de fichier unique
        $nomFichier = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
        $cheminFichier = $uploadDir . $nomFichier;

        // Déplacer le fichier
        if (!move_uploaded_file($file['tmp_name'], $cheminFichier)) {
            throw new Exception("Erreur lors de la sauvegarde du fichier: " . error_get_last()['message']);
        }

        $tailleFichier = $file['size'];
    } else {
        // Pas de fichier ou erreur d'upload
        if (isset($_FILES['fichier'])) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'Le fichier est trop volumineux (limite serveur)',
                UPLOAD_ERR_FORM_SIZE => 'Le fichier est trop volumineux (limite formulaire)',
                UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement téléchargé',
                UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléchargé',
                UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
                UPLOAD_ERR_CANT_WRITE => 'Impossible d\'écrire le fichier sur le disque',
                UPLOAD_ERR_EXTENSION => 'Upload arrêté par une extension PHP'
            ];

            $errorCode = $_FILES['fichier']['error'];
            if ($errorCode !== UPLOAD_ERR_NO_FILE) {
                $errorMsg = $errorMessages[$errorCode] ?? "Erreur d'upload inconnue ($errorCode)";
                throw new Exception($errorMsg);
            }
        }

        // Pas de fichier, on utilise un nom par défaut
        $nomFichier = 'document_' . uniqid() . '.txt';
        $tailleFichier = 0;
    }
    
    // Insérer en base de données
    $stmt = $pdo->prepare("
        INSERT INTO documents (titre, categorie, type, description, nom_fichier, taille_fichier)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $result = $stmt->execute([
        $titre,
        $categorie,
        $type,
        $description,
        $nomFichier,
        $tailleFichier
    ]);
    
    if ($result) {
        $documentId = $pdo->lastInsertId();
        echo json_encode([
            'success' => true, 
            'message' => 'Document ajouté avec succès',
            'document_id' => $documentId
        ]);
    } else {
        throw new Exception("Erreur lors de l'insertion en base de données");
    }
}

function editDocument() {
    global $pdo;
    
    $id = $_POST['id'] ?? '';
    $titre = $_POST['titre'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (empty($id) || empty($titre) || empty($categorie) || empty($type)) {
        throw new Exception("Tous les champs obligatoires doivent être remplis");
    }
    
    // Récupérer le document existant
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$document) {
        throw new Exception("Document non trouvé");
    }
    
    $nomFichier = $document['nom_fichier'];
    $tailleFichier = $document['taille_fichier'];
    
    // Gestion du remplacement de fichier
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['fichier'];
        $uploadDir = '../uploads/documents/';
        
        // Supprimer l'ancien fichier s'il existe
        $ancienFichier = $uploadDir . $document['nom_fichier'];
        if (file_exists($ancienFichier)) {
            unlink($ancienFichier);
        }
        
        // Générer un nouveau nom de fichier
        $nomFichier = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
        $nouveauChemin = $uploadDir . $nomFichier;
        
        // Déplacer le nouveau fichier
        if (!move_uploaded_file($file['tmp_name'], $nouveauChemin)) {
            throw new Exception("Erreur lors de la sauvegarde du nouveau fichier");
        }
        
        $tailleFichier = $file['size'];
    }
    
    // Mettre à jour en base de données
    $stmt = $pdo->prepare("
        UPDATE documents 
        SET titre = ?, categorie = ?, type = ?, description = ?, nom_fichier = ?, taille_fichier = ?
        WHERE id = ?
    ");
    
    $stmt->execute([
        $titre,
        $categorie,
        $type,
        $description,
        $nomFichier,
        $tailleFichier,
        $id
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Document modifié avec succès']);
}

function deleteDocument() {
    global $pdo;
    
    $id = $_POST['id'] ?? '';
    
    if (empty($id)) {
        throw new Exception("ID du document manquant");
    }
    
    // Récupérer le document pour supprimer le fichier
    $stmt = $pdo->prepare("SELECT nom_fichier FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($document) {
        $cheminFichier = '../uploads/documents/' . $document['nom_fichier'];
        if (file_exists($cheminFichier)) {
            unlink($cheminFichier);
        }
    }
    
    // Supprimer de la base de données
    $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true, 'message' => 'Document supprimé avec succès']);
}

function getDocument() {
    global $pdo;
    
    $id = $_GET['id'] ?? '';
    
    if (empty($id)) {
        throw new Exception("ID du document manquant");
    }
    
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$document) {
        throw new Exception("Document non trouvé");
    }
    
    echo json_encode(['success' => true, 'document' => $document]);
}
?>
