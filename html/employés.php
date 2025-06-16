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
</head>

<body>
  <div class="appcontainer">
    <div class="sidebar"><div id="sidebarContainer"></div></div>
    <div class="main"><div id="headerContainer"></div></div>
  </div>

  <main class="app-container">
    <header class="app-header">
      <h1>Employés</h1>
      <div class="actions">
        <input type="search" id="filterInput" placeholder="Rechercher un employé…" />
        <button id="addEmployeeBtn" class="btn-primary">Ajouter</button>
      </div>
    </header>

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
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($employees)): ?>
            <?php foreach ($employees as $row): ?>
              <tr>
                <td><img class="avatar" src="<?= htmlspecialchars($row['photo']) ?>" alt="Photo <?= htmlspecialchars($row['nom']) ?>" /></td>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['poste']) ?></td>
                <td><?= htmlspecialchars($row['departement']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telephone']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7">Aucun employé trouvé</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>

  <!-- Modal -->
  <div id="modal" class="modal-overlay hidden">
    <div class="modal-content">
      <h2>Ajouter un employé</h2>
      <form id="employeeForm">
        <label>URL photo</label>
        <input type="url" id="photoUrl" name="photoUrl" />
        <label>Nom</label>
        <input type="text" id="name" name="name" required />
        <label>Poste</label>
        <input type="text" id="position" name="position" required />
        <label>Département</label>
        <input type="text" id="department" name="department" required />
        <label>Email</label>
        <input type="email" id="email" name="email" required />
        <label>Téléphone</label>
        <input type="tel" id="phone" name="phone" required />
        <div class="modal-actions">
          <button type="submit" class="btn-primary">Ajouter</button>
          <button type="button" id="cancelBtn" class="btn-secondary">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <script src="../js/employee.js"></script>
  <script>
    fetch("../component/header-icons.html")
      .then(r => r.text())
      .then(html => document.getElementById("headerContainer").innerHTML = html);

    fetch("../component/sidebar-button.html")
      .then(r => r.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;
        const buttons = document.querySelectorAll('.sidebar button');
        buttons.forEach(btn => btn.addEventListener("click", () => {
          buttons.forEach(b => b.classList.remove("active"));
          btn.classList.add("active");
        }));
      });
  </script>
</body>
</html>
