<?php
// Connexion à la base de données avec PDO
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// Récupérer les employés
try {
    $stmt = $pdo->query("SELECT * FROM employees");
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $employees = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des employés avec photos</title>
  <link rel="stylesheet" href="../css/employee.css" />
  <link rel="stylesheet" href="../css/sidebar.css">
  <style>
    .btn-primary {
      background: #244e92 !important;
      color: white !important;
      border: none !important;
      padding: 11px 25px !important;
      border-radius: 25px !important;
      cursor: pointer !important;
      font-weight: 600 !important;
      font-size: 1rem !important;
      box-shadow: 0 4px 8px rgba(59,130,246,0.3) !important;
      transition: background-color 0.3s ease, box-shadow 0.3s ease !important;
      text-decoration: none !important;
      display: inline-block !important;
    }

    .btn-primary:hover {
      background: #173d8e !important;
      box-shadow: 0 6px 15px rgba(37,99,235,0.4) !important;
    }
  </style>
</head>
<body> 
  <aside class="sidebar"><div id="sidebarContainer"></div></aside>

  <main class="main">
    <header id="headerContainer"></header>

    <div class="app-container">
      <header class="app-header">
        <h1>Gestion des employés</h1>
        <div class="actions">
          <input type="text" id="filterInput" placeholder="Rechercher un employé...">
          <button id="addEmployeeBtn" class="btn-primary">+ Ajouter un employé</button>
        </div>
      </header>

      <div class="info-message">
        <p><i class="fas fa-info-circle"></i> Cliquez sur un employé pour voir toutes ses informations détaillées.</p>
      </div>

      <section class="table-wrapper">
        <table id="employeesTable" class="styled-table">
          <thead>
            <tr>
              <th>Photo</th>
              <th>ID</th>
              <th>Nom</th>
              <th>Poste</th>
              <th>Département</th>
              <th>Email</th>
              <th>Téléphone</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($employees as $emp): ?>
              <tr class="employee-row clickable-row" data-id="<?= $emp['id'] ?>" id="employee-row-<?php echo htmlspecialchars($emp['id']); ?>">
                <td>
                  <img class="avatar" src="<?= htmlspecialchars($emp['photo'] ?: '../img/default.jpg') ?>" alt="Photo de <?= htmlspecialchars($emp['nom']) ?>" loading="lazy">
                </td>
                <td><?= $emp['id'] ?></td>
                <td><?= htmlspecialchars($emp['nom']) ?></td>
                <td><?= htmlspecialchars($emp['poste']) ?></td>
                <td><?= htmlspecialchars($emp['departement']) ?></td>
                <td><?= htmlspecialchars($emp['email']) ?></td>
                <td><?= htmlspecialchars($emp['telephone']) ?></td>
                <td>
                  <select class="status-select" data-id="<?= $emp['id'] ?>">
                    <option value="Actif" <?= ($emp['statut_emploi'] == 'Actif' || $emp['statut_emploi'] == '') ? 'selected' : '' ?>>Actif</option>
                    <option value="A quitté" <?= ($emp['statut_emploi'] == 'A quitté') ? 'selected' : '' ?>>A quitté</option>
                  </select>
                </td>
                <td class="actions_cell">
                  <div class="action-menu">
                    <button class="action-btn" onclick="toggleActionMenu(this)">⋮</button>
                    <div class="action-menu-content">
                      <a href="#" class="edit-action" data-id="<?= $emp['id'] ?>">Modifier</a>
                      <a href="#" class="delete-action" data-id="<?= $emp['id'] ?>">Supprimer</a>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </div>
  </main>

  <div id="modal" class="modal-overlay hidden">
    <!-- ... contenu du modal inchangé ... -->
  </div>
<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".employee-row").forEach(row => {
    row.addEventListener("click", function (e) {
      const isClickInsideAction =
        e.target.closest(".action-menu") ||
        e.target.closest(".action-menu-content") ||
        e.target.closest(".action-btn") ||
        e.target.closest(".edit-action") ||
        e.target.closest(".delete-action") ||
        e.target.closest(".status-select") ||
        e.target.closest(".actions-cell"); // cette ligne utilise la classe qu’on a ajoutée

      if (isClickInsideAction) return;

      const id = this.dataset.id;
      if (id) {
        window.location.href = `../html/fiche-employe.php?id=${id}`;
      }
    });
  });
});
</script>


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
  <script src="../js/employee.js"></script>
</body>
</html>
