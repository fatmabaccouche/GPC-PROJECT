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
  <link rel="stylesheet" href="../css/sidebar.css">
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <main class="app-container">
      <header class="app-header">
        <h1>Fiche Employé</h1>
        <div class="actions">
          <!-- Actions si nécessaire -->
        </div>
      </header>

      <form method="POST" action="../php/update-employe.php" enctype="multipart/form-data" id="editForm">
        <div class="employee-card">
          <div class="left-section">
            <div class="profile-section">
              <label for="photoInput" class="profile-image" id="profileImage"
                     style="background-image: url('<?= htmlspecialchars($photo) ?>'); background-size: cover;">
              </label>
              <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;">
              <input type="hidden" name="id" value="<?= $employe['id'] ?>">

              <!-- Nom -->
              <div class="employee-name info-value" contenteditable="false" data-name="nom"><?= afficher($employe['nom']) ?></div>
              <input type="hidden" name="nom" value="<?= afficher($employe['nom']) ?>">

              <!-- Poste -->
              <div class="employee-title info-value" contenteditable="false" data-name="poste"><?= afficher($employe['poste']) ?></div>
              <input type="hidden" name="poste" value="<?= afficher($employe['poste']) ?>">
            </div>

            <div class="section-title">Informations personnelles :</div>
            <?php
              $fields = [
                'sexe' => 'Sexe',
                'date_naissance' => 'Date de naissance',
                'cin' => 'CIN',
                'nationalite' => 'Nationalité',
                'telephone' => 'Téléphone',
                'email' => 'Email'
              ];
              foreach ($fields as $name => $label): ?>
              <div class="info-item">
                <span class="info-label"><?= $label ?> :</span>
                <span class="info-value" contenteditable="false" data-name="<?= $name ?>"><?= afficher($employe[$name]) ?></span>
                <input type="hidden" name="<?= $name ?>" value="<?= afficher($employe[$name]) ?>">
              </div>
            <?php endforeach; ?>
          </div>

          <div class="right-section">
            <div class="section-title">Informations professionnelles :</div>
            <?php
              $fieldsPro = [
                'departement' => 'Département',
                'poste' => 'Poste',
                'date_recrutement' => 'Date de recrutement',
                'type_contrat' => 'Type de contrat',
                'historique_postes' => 'Historique des postes'
              ];
              foreach ($fieldsPro as $name => $label): ?>
              <div class="info-item">
                <span class="info-label"><?= $label ?> :</span>
                <span class="info-value" contenteditable="false" data-name="<?= $name ?>"><?= afficher($employe[$name]) ?></span>
                <input type="hidden" name="<?= $name ?>" value="<?= afficher($employe[$name]) ?>">
              </div>
            <?php endforeach; ?>

            <!-- Statut emploi -->
            <div class="info-item">
              <span class="info-label">Statut de l'emploi :</span>
              <select name="statut_emploi">
                <option value="Actif" <?= $employe['statut_emploi'] === 'Actif' ? 'selected' : '' ?>>Actif</option>
                <option value="A quitté" <?= $employe['statut_emploi'] === 'A quitté' ? 'selected' : '' ?>>A quitté</option>
              </select>
            </div>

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
  </main>

  <!-- Injections dynamiques -->
  <script>
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;
        const buttons = document.querySelectorAll('.sidebar button');
        buttons.forEach(btn => {
          btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
          });
        });
      });
  </script>

  <script src="../js/sidebar.js"></script>
  <script src="../js/fiche-employe.js"></script>
</body>
</html>
