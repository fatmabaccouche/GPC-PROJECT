<?php
$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $stmt = $pdo->query("SELECT * FROM candidatures ORDER BY id DESC");
  $candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode($candidats);
} catch (PDOException $e) {
  echo json_encode([]);
}
