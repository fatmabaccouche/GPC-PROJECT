<?php
// Connexion à la base de données
require_once 'db.php';

// Récupération des données JSON
$data = json_decode(file_get_contents('php://input'), true);

// Utiliser une photo par défaut si aucune photo n'est fournie
$photo = !empty($data['photo']) ? $data['photo'] : 'https://via.placeholder.com/100';

// Récupération des champs depuis les données JSON
$name = $data['name'];
$position = $data['position'];
$department = $data['department'];
$email = $data['email'];
$phone = $data['phone'];
$employmentStatus = $data['employmentStatus'] ?? 'Actif';

try {
    // Insertion dans la base de données
    $stmt = $pdo->prepare("INSERT INTO employees (nom, poste, departement, email, telephone, photo, statut_emploi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([$name, $position, $department, $email, $phone, $photo, $employmentStatus]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Employé ajouté avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de l\'employé']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?>
