<?php
require '../php/db.php';

if (!isset($_GET['id'])) {
    die('ID employé manquant.');
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employe) {
    die('Employé introuvable.');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Employé</title>
    <link rel="stylesheet" href="../css/fiche-employe.css">
</head>
<body>
    <main class="main">
        <div class="employee-card">
            <form action="../php/update-employe.php" method="post" enctype="multipart/form-data" class="left-section">
                <input type="hidden" name="id" value="<?= $employe['id'] ?>">

                <div class="profile-section">
                    <label for="photo" class="profile-image" style="background-image: url('<?= htmlspecialchars($employe['photo'] ?: '../img/default.jpg') ?>'); background-size: cover;">
                        <?= strtoupper(substr($employe['nom'], 0, 2)) ?>
                    </label>
                    <input type="file" id="photo" name="photo" accept="image/*" style="display:none;">
                </div>

                <label>Nom: <input type="text" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>"></label><br>
                <label>Sexe: <input type="text" name="sexe" value="<?= htmlspecialchars($employe['sexe']) ?>"></label><br>
                <label>CIN: <input type="text" name="cin" value="<?= htmlspecialchars($employe['cin']) ?>"></label><br>
                <label>Nationalité: <input type="text" name="nationalite" value="<?= htmlspecialchars($employe['nationalite']) ?>"></label><br>
                <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($employe['email']) ?>"></label><br>
                <label>Téléphone: <input type="text" name="telephone" value="<?= htmlspecialchars($employe['telephone']) ?>"></label><br>

                <label>Département: <input type="text" name="departement" value="<?= htmlspecialchars($employe['departement']) ?>"></label><br>
                <label>Poste: <input type="text" name="poste" value="<?= htmlspecialchars($employe['poste']) ?>"></label><br>
                <label>Date de recrutement: <input type="date" name="date_recrutement" value="<?= htmlspecialchars($employe['date_recrutement']) ?>"></label><br>
                <label>Type de contrat: <input type="text" name="type_contrat" value="<?= htmlspecialchars($employe['type_contrat']) ?>"></label><br>
                <label>Historique des postes:<br>
                    <textarea name="historique_postes" rows="4" cols="50"><?= htmlspecialchars($employe['historique_postes']) ?></textarea>
                </label><br>

                <button type="submit" class="btn">Enregistrer</button>
            </form>
        </div>
    </main>
</body>
</html>
