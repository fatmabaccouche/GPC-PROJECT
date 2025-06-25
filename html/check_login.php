<?php
header('Content-Type: application/json');
require_once '../php/db_connect.php'; // fichier où tu connectes à ta BDD via PDO

// Récupérer les données POST JSON
$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// Valider les champs
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
    exit;
}

try {
    // Requête pour vérifier l’existence de l’utilisateur
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Email non trouvé
        echo json_encode(['success' => false, 'message' => 'Email non trouvé']);
        exit;
    }

    // Vérifier le mot de passe (supposons que tu stockes un hash)
    if (!password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Mot de passe incorrect']);
        exit;
    }

    // Succès
    echo json_encode(['success' => true, 'message' => 'Connexion réussie']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
