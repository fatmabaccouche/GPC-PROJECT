<?php
$host = 'localhost';
$db = 'rhgpc';
$user = 'root';
$pass = ''; // vide si tu es sur XAMPP ou MAMP par défaut

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
