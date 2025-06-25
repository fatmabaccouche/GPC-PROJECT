<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nom = $_POST['nom'] ?? '';
    $poste = $_POST['poste'] ?? '';
    $departement = $_POST['departement'] ?? '';
    $date_recrutement = $_POST['date_recrutement'] ?? '';
    $type_contrat = $_POST['type_contrat'] ?? '';
    $historique_postes = $_POST['historique_postes'] ?? '';
    $sexe = $_POST['sexe'] ?? '';
    $date_naissance = $_POST['date_naissance'] ?? '';
    $cin = $_POST['cin'] ?? '';
    $nationalite = $_POST['nationalite'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $statut_emploi = $_POST['statut_emploi'] ?? 'Actif';

    // Photo
    $photoPath = null;
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid() . '_' . basename($_FILES['photo']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photoPath = $targetPath;
        }
    }

    try {
        $sql = "UPDATE employees SET 
                    nom = :nom,
                    poste = :poste,
                    departement = :departement,
                    date_recrutement = :date_recrutement,
                    type_contrat = :type_contrat,
                    historique_postes = :historique_postes,
                    sexe = :sexe,
                    date_naissance = :date_naissance,
                    cin = :cin,
                    nationalite = :nationalite,
                    telephone = :telephone,
                    email = :email,
                    statut_emploi = :statut_emploi";

        if ($photoPath) {
            $sql .= ", photo = :photo";
        }

        $sql .= " WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':poste', $poste);
        $stmt->bindParam(':departement', $departement);
        $stmt->bindParam(':date_recrutement', $date_recrutement);
        $stmt->bindParam(':type_contrat', $type_contrat);
        $stmt->bindParam(':historique_postes', $historique_postes);
        $stmt->bindParam(':sexe', $sexe);
        $stmt->bindParam(':date_naissance', $date_naissance);
        $stmt->bindParam(':cin', $cin);
        $stmt->bindParam(':nationalite', $nationalite);
        $stmt->bindParam(':telephone', $telephone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':statut_emploi', $statut_emploi);
        if ($photoPath) {
            $stmt->bindParam(':photo', $photoPath);
        }
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        header("Location: ../html/employés.php");
        exit();
    } catch (PDOException $e) {
        die("Erreur de mise à jour : " . $e->getMessage());
    }
}
?>
