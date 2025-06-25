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

  <!-- Style forcé pour le bouton -->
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
  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

<main class="app-container">
  <header class="app-header">
    <h1>Gestion des employés</h1>
    <div class="actions">
<<<<<<< HEAD
      <button id="addEmployeeBtn" class="btn-primary">+ Ajouter un employé</button>
=======
      <input type="text" id="filterInput" placeholder="Rechercher un employé...">
      <button id="addEmployeeBtn" class="btn-primary">Ajouter un employé</button>
>>>>>>> 794efb29914f7b8ce458a4839d4b21c71b943693
    </div>
  </header>

  <div class="info-message">
    <p><i class="fas fa-info-circle"></i> Le tableau ci-dessous présente les informations essentielles. Cliquez sur un employé pour voir toutes ses informations détaillées.</p>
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
            <tr class="employee-row" id="employee-row-<?php echo htmlspecialchars($employe['id']); ?>">
            <td class="employee-row" data-id="<?= $emp['id'] ?>">
              <img 
                class="avatar" 
                src="<?= htmlspecialchars($emp['photo'] ?: '../img/default.jpg') ?>" 
                alt="Photo de <?= htmlspecialchars($emp['nom']) ?>" 
                loading="lazy"
              >
            </td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= $emp['id'] ?></td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['nom']) ?></td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['poste']) ?></td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['departement']) ?></td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['email']) ?></td>
            <td class="employee-row" data-id="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['telephone']) ?></td>
            <td>
              <select class="status-select" data-id="<?= $emp['id'] ?>">
                <option value="Actif" <?= ($emp['statut_emploi'] == 'Actif' || $emp['statut_emploi'] == '') ? 'selected' : '' ?>>Actif</option>
                <option value="A quitté" <?= ($emp['statut_emploi'] == 'A quitté') ? 'selected' : '' ?>>A quitté</option>
              </select>
            </td>
            <td>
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
      
      <!-- Nouveaux champs -->
      <label>Sexe</label>
      <select id="sexe" name="sexe">
        <option value="Homme">Homme</option>
        <option value="Femme">Femme</option>
      </select>
      
      <label>Date de naissance</label>
      <input type="date" id="dateNaissance" name="dateNaissance" />
      
      <label>CIN</label>
      <input type="text" id="cin" name="cin" />
      
      <label>Nationalité</label>
      <input type="text" id="nationalite" name="nationalite" />
      
      <label>Date de recrutement</label>
      <input type="date" id="dateRecrutement" name="dateRecrutement" />
      
      <label>Type de contrat</label>
      <select id="typeContrat" name="typeContrat">
        <option value="CDI">CDI</option>
        <option value="CDD">CDD</option>
        <option value="Stage">Stage</option>
        <option value="Intérim">Intérim</option>
      </select>
      
      <label>Historique des postes</label>
      <textarea id="historiquePostes" name="historiquePostes" rows="3"></textarea>
      
      <label>Statut</label>
      <select id="employmentStatus" name="employmentStatus">
        <option value="Actif" selected>Actif</option>
        <option value="A quitté">A quitté</option>
      </select>
      <div class="modal-actions">
        <button type="submit" class="btn-primary">Ajouter</button>
        <button type="button" id="cancelBtn" class="btn-secondary">Annuler</button>
      </div>
    </form>
  </div>
</div>
<!-- Injections dynamiques -->
  <script>
    // Injecte le header
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    // Injecte la sidebar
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
