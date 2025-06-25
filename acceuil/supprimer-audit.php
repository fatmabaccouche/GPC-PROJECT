<?php
require '../php/db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée");
    }

    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception("ID de l'audit manquant");
    }

    $id = $_POST['id'];

    // Supprimer aussi les priorités liées à cet audit
    $deletePriorites = $pdo->prepare("DELETE FROM priorites_rh WHERE source_module = 'audit' AND id_source = ?");
    $deletePriorites->execute([$id]);

    // Supprimer l'audit
    $stmt = $pdo->prepare("DELETE FROM audits WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        header("Location: audit.php?success=deleted");
    } else {
        header("Location: audit.php?error=not_found");
    }

} catch (Exception $e) {
    header("Location: audit.php?error=" . urlencode($e->getMessage()));
}
exit();
?>
