<?php
require '../php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $stmt = $pdo->prepare("UPDATE audits SET titre = ?, description = ?, date_audit = ?, date_echeance = ?, statut = ?, details = ? WHERE id = ?");
    $stmt->execute([
      $_POST['titre'],
      $_POST['description'],
      $_POST['date_audit'],
      $_POST['date_echeance'],
      $_POST['statut'],
      $_POST['details'],
      $_POST['id']
    ]);
    header("Location: audit.php?success=1");
  } catch (Exception $e) {
    header("Location: audit.php?error=" . urlencode($e->getMessage()));
  }
  exit();
}
?>
