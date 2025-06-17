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
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      background-color: #999;
      border: 3px solid #10266e;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-weight: bold;
      font-size: 26px;
      text-align: center;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <main class="main">
    <div class="employee-card">
      <div class="left-section">
        <div class="profile-section">
          <form method="POST" action="../php/modifier-employe.php" enctype="multipart/form-data">
            <label for="photoInput" class="profile-image" id="profileImage"
              style="background-image: url('<?= htmlspecialchars($photo) ?>'); background-size: cover;">
              <?= strtoupper(substr($employe['nom'], 0, 2)) ?>
            </label>
            <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;" onchange="previewImage(this)">
            <input type="hidden" name="id" value="<?= $employe['id'] ?>">
            <button type="submit" class="btn">Enregistrer la nouvelle photo</button>
          </form>

          <div class="employee-name"><?= afficher($employe['nom']) ?></div>
          <div class="employee-title"><?= afficher($employe['poste']) ?></div>
        </div>

        <div class="section-title">Informations personnelles :</div>
        <div class="info-item"><span class="info-label">Sexe :</span><span class="info-value"><?= afficher($employe['sexe']) ?></span></div>
        <div class="info-item"><span class="info-label">CIN :</span><span class="info-value"><?= afficher($employe['cin']) ?></span></div>
        <div class="info-item"><span class="info-label">Nationalité :</span><span class="info-value"><?= afficher($employe['nationalite']) ?></span></div>
        <div class="info-item"><span class="info-label">Téléphone :</span><span class="info-value"><?= afficher($employe['telephone']) ?></span></div>
        <div class="info-item"><span class="info-label">Email :</span><span class="info-value"><?= afficher($employe['email']) ?></span></div>
      </div>

      <div class="right-section">
        <div class="section-title">Informations professionnelles :</div>
        <div class="info-item"><span class="info-label">Département :</span><span class="info-value"><?= afficher($employe['departement']) ?></span></div>
        <div class="info-item"><span class="info-label">Poste :</span><span class="info-value"><?= afficher($employe['poste']) ?></span></div>
        <div class="info-item"><span class="info-label">Date de recrutement :</span><span class="info-value"><?= afficher($employe['date_recrutement']) ?></span></div>
        <div class="info-item"><span class="info-label">Type de contrat :</span><span class="info-value"><?= afficher($employe['type_contrat']) ?></span></div>
        <div class="info-item"><span class="info-label">Historique des postes :</span><span class="info-value"><?= afficher($employe['historique_postes']) ?></span></div>

        <div class="btn-group">
          <button class="btn" onclick="window.print()">Imprimer</button>
          <a href="../php/modifier-employe.php?id=<?= $employe['id'] ?>" class="btn">Modifier</a>
          <form action="../php/supprimer-employe.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $employe['id'] ?>">
            <button class="btn btn-danger" onclick="return confirm('Supprimer cet employé ?')">Supprimer</button>
          </form>
        </div>
      </div>
    </div>
  </main>

  <script>
    function previewImage(input) {
      const file = input.files[0];
      if (file && file.type.startsWith("image/")) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const imageContainer = document.getElementById("profileImage");
          imageContainer.style.backgroundImage = `url('${e.target.result}')`;
        };
        reader.readAsDataURL(file);
      }
    }
  </script>
</body>
</html>
