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

$photo = !empty($employe['photo']) ? $employe['photo'] : '../img/default.jpg';

function afficher($champ, $defaut = "Non renseigné") {
  return isset($champ) && trim($champ) !== '' ? htmlspecialchars($champ) : $defaut;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Fiche Employé</title>
  <link rel="stylesheet" href="../css/fiche-employe.css">
  <style>
    .profile-image {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background-color: #ddd;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      font-weight: bold;
      margin: 0 auto 10px;
      cursor: pointer;
    }
    .editable {
      border-bottom: 1px dashed #888;
      padding: 2px;
    }
  </style>
</head>
<body>
  <main class="main">
    <form method="POST" action="../php/update-employe.php" enctype="multipart/form-data" id="editForm">
      <div class="employee-card">
        <div class="left-section">
          <div class="profile-section">
            <label for="photoInput" class="profile-image" id="profileImage"
              style="background-image: url('<?= htmlspecialchars($photo) ?>'); background-size: cover;">
              <?= strtoupper(substr($employe['nom'], 0, 2)) ?>
            </label>
            <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;">
            <input type="hidden" name="id" value="<?= $employe['id'] ?>">

            <div class="employee-name" contenteditable="false"><?= afficher($employe['nom']) ?></div>
            <div class="employee-title" contenteditable="false"><?= afficher($employe['poste']) ?></div>
          </div>

          <div class="section-title">Informations personnelles :</div>
          <div class="info-item"><span class="info-label">Sexe :</span><span class="info-value" contenteditable="false"><?= afficher($employe['sexe']) ?></span></div>
          <div class="info-item"><span class="info-label">CIN :</span><span class="info-value" contenteditable="false"><?= afficher($employe['cin']) ?></span></div>
          <div class="info-item"><span class="info-label">Nationalité :</span><span class="info-value" contenteditable="false"><?= afficher($employe['nationalite']) ?></span></div>
          <div class="info-item"><span class="info-label">Téléphone :</span><span class="info-value" contenteditable="false"><?= afficher($employe['telephone']) ?></span></div>
          <div class="info-item"><span class="info-label">Email :</span><span class="info-value" contenteditable="false"><?= afficher($employe['email']) ?></span></div>
        </div>

        <div class="right-section">
          <div class="section-title">Informations professionnelles :</div>
          <div class="info-item"><span class="info-label">Département :</span><span class="info-value" contenteditable="false"><?= afficher($employe['departement']) ?></span></div>
          <div class="info-item"><span class="info-label">Poste :</span><span class="info-value" contenteditable="false"><?= afficher($employe['poste']) ?></span></div>
          <div class="info-item"><span class="info-label">Date de recrutement :</span><span class="info-value" contenteditable="false"><?= afficher($employe['date_recrutement']) ?></span></div>
          <div class="info-item"><span class="info-label">Type de contrat :</span><span class="info-value" contenteditable="false"><?= afficher($employe['type_contrat']) ?></span></div>
          <div class="info-item"><span class="info-label">Historique des postes :</span><span class="info-value" contenteditable="false"><?= afficher($employe['historique_postes']) ?></span></div>

          <div class="btn-group">
            <button class="btn" onclick="window.print()" type="button">Imprimer</button>
            <button class="btn" id="editBtn" type="button">Modifier</button>
            <button class="btn btn-success" id="saveBtn" style="display:none;">Enregistrer</button>
            <form action="../php/supprimer-employe.php" method="post" style="display:inline;">
              <input type="hidden" name="id" value="<?= $employe['id'] ?>">
              <button class="btn btn-danger" onclick="return confirm('Supprimer cet employé ?')">Supprimer</button>
            </form>
          </div>
        </div>
      </div>
    </form>
  </main>

  <script src="../js/fiche-employe.js"></script>
</body>
</html>
