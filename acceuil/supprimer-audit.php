<?php
require '../php/db.php';
$id = $_POST['id'];
$stmt = $pdo->prepare("DELETE FROM audits WHERE id = ?");
$stmt->execute([$id]);
?>
