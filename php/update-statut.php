<?php
$data = json_decode(file_get_contents("php://input"), true);

$pdo = new PDO("mysql:host=localhost;dbname=rhgpc", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
$stmt->execute([$data['statut'], $data['id']]);

echo json_encode(['success' => true]);
?>
