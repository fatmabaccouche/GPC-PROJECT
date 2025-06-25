<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require_once 'db_connect.php';  // attention au chemin !

// Récupération des données JSON reçues
$data = json_decode(file_get_contents('php://input'), true);

$nom = trim($data['nom'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Validation
if (empty($nom) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
    exit;
}

try {
    // Vérifier si email existe déjà
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé.']);
        exit;
    }

    // Hasher le mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insérer en BDD
    $stmt = $pdo->prepare("INSERT INTO users (nom, email, password_hash) VALUES (:nom, :email, :password_hash)");
    $stmt->execute([
        'nom' => $nom,
        'email' => $email,
        'password_hash' => $password_hash
    ]);

    echo json_encode(['success' => true, 'message' => 'Compte créé avec succès']);
} catch (Exception $e) {
    // En prod, ne pas renvoyer l'erreur détaillée mais ici c’est utile pour debug
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
