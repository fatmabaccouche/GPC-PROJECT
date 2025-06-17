<?php
require '../php/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nom = $_POST['nom'];
    $sexe = $_POST['sexe'];
    $cin = $_POST['cin'];
    $nationalite = $_POST['nationalite'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $departement = $_POST['departement'];
    $poste = $_POST['poste'];
    $date_recrutement = $_POST['date_recrutement'];
    $type_contrat = $_POST['type_contrat'];
    $historique_postes = $_POST['historique_postes'];

    // Traitement photo si uploadée
    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = 'photo_' . time() . '.' . $ext;
        $destination = '../uploads/' . $filename;

        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0755, true);
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
            $photoPath = $destination;
        }
    }

    // Préparation requête SQL
    if ($photoPath) {
        $stmt = $pdo->prepare("UPDATE employees SET nom=?, sexe=?, cin=?, nationalite=?, email=?, telephone=?, departement=?, poste=?, date_recrutement=?, type_contrat=?, historique_postes=?, photo=? WHERE id=?");
        $stmt->execute([
            $nom, $sexe, $cin, $nationalite, $email, $telephone, $departement, $poste,
            $date_recrutement, $type_contrat, $historique_postes, $photoPath, $id
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE employees SET nom=?, sexe=?, cin=?, nationalite=?, email=?, telephone=?, departement=?, poste=?, date_recrutement=?, type_contrat=?, historique_postes=? WHERE id=?");
        $stmt->execute([
            $nom, $sexe, $cin, $nationalite, $email, $telephone, $departement, $poste,
            $date_recrutement, $type_contrat, $historique_postes, $id
        ]);
    }

    header("Location: ../html/fiche-employe.php?id=" . $id);
    exit;
}
?>
