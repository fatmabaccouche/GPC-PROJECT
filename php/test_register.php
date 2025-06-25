<?php
require_once 'php/db_connect.php';

$nom = 'Test Nom';
$email = 'test@exemple.com';
$password = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (email, password_hash, nom) VALUES (:email, :password, :nom)");
$stmt->execute([
    'email' => $email,
    'password' => $password,
    'nom' => $nom
]);

echo "OK";
