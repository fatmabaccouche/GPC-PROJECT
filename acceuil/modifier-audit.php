<?php
require '../php/db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM audits WHERE id = ?");
$stmt->execute([$id]);
echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
?>
