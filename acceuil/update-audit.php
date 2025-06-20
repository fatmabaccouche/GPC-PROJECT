<?php
require '../php/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("UPDATE audits SET titre = ?, description = ?, statut = ?, details = ? WHERE id = ?");
  $stmt->execute([
    $_POST['titre'],
    $_POST['description'],
    $_POST['statut'],
    $_POST['details'],
    $_POST['id']
  ]);
  header("Location: audit.php");
}
?>
