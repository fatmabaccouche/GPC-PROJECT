<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM candidatures ORDER BY id DESC");
$candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($candidats);
?>
