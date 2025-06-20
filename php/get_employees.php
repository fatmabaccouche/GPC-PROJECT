<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT id, nom, poste, departement, email, telephone, photo, statut_emploi FROM employees ORDER BY id DESC");
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des employés : " . $e->getMessage());
}
?>