<?php
$data = json_decode(file_get_contents("php://input"), true);

$pdo = new PDO("mysql:host=localhost;dbname=rhgpc", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare("INSERT INTO candidatures (nom, poste, email, telephone, cv_url) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$data['nom'], $data['poste'], $data['email'], $data['telephone'], $data['cv_url']]);

echo json_encode(['success' => true]);
?>
