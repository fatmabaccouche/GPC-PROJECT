<?php
// Connexion à la base de données
$mysqli = new mysqli("localhost", "root", "", "gpc"); // adapter selon ton cas

if ($mysqli->connect_error) {
    http_response_code(500);
    echo "Erreur de connexion: " . $mysqli->connect_error;
    exit();
}

// Récupération des données JSON envoyées
$data = json_decode(file_get_contents("php://input"), true);

// Vérification des champs obligatoires
if (!isset($data['name'], $data['position'], $data['department'], $data['email'], $data['phone'])) {
    http_response_code(400);
    echo "Champs manquants";
    exit();
}

// Champs
$photo = $data['photo'] ?? '';
$name = $data['name'];
$position = $data['position'];
$department = $data['department'];
$email = $data['email'];
$phone = $data['phone'];

// Insertion dans la base
$stmt = $mysqli->prepare("INSERT INTO employees (photo, name, position, department, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $photo, $name, $position, $department, $email, $phone);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo "Erreur lors de l'ajout";
}

$stmt->close();
$mysqli->close();
?>
