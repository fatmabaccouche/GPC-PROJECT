<?php
require '../php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $date_audit = $_POST['date_audit'] ?? '';
        $date_echeance = $_POST['date_echeance'] ?? '';
        $statut = $_POST['statut'] ?? 'Planifié';
        $details = $_POST['details'] ?? '';

        // Validation des données
        if (empty($titre)) {
            throw new Exception("Le titre est requis");
        }

        if (empty($date_audit)) {
            throw new Exception("La date de l'audit est requise");
        }

        if (empty($date_echeance)) {
            throw new Exception("La date d'échéance est requise");
        }

        // Si les détails sont vides, on met un JSON vide par défaut
        if (empty($details)) {
            $details = '[]';
        } else {
            // Validation optionnelle du JSON pour les détails
            $detailsArray = json_decode($details, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                // Si ce n'est pas un JSON valide, on le met en tant que texte simple
                $details = '[{"texte":"' . addslashes($details) . '","type":"info"}]';
            }
        }

        // Insertion dans la base de données
        $stmt = $pdo->prepare("INSERT INTO audits (titre, description, date_audit, date_echeance, statut, details) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $date_audit, $date_echeance, $statut, $details]);

        // Redirection vers la page audit
        header("Location: audit.php");
        exit();

    } catch (Exception $e) {
        // En cas d'erreur, rediriger avec un message d'erreur
        header("Location: audit.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // Si ce n'est pas une requête POST, rediriger vers la page audit
    header("Location: audit.php");
    exit();
}
?>
