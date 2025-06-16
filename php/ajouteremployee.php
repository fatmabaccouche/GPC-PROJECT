<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Erreur de connexion"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (
    empty($data['name']) || empty($data['position']) || empty($data['department']) ||
    empty($data['email']) || empty($data['phone'])
) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Champs requis manquants"]);
    exit;
}

$photo = !empty($data['photo']) ? $data['photo'] : 'https://via.placeholder.com/100';
$name = $data['name'];
$position = $data['position'];
$department = $data['department'];
$email = $data['email'];
$phone = $data['phone'];

try {
    $stmt = $pdo->prepare("INSERT INTO employees (photo, nom, poste, departement, email, telephone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$photo, $name, $position, $department, $email, $phone]);
    echo json_encode(["success" => true]);
} catch (Exception $e) {
   // print_r($e); die ;
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Erreur d'insertion"]);
}
