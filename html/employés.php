<?php
require '../php/db.php';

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
  <title>Liste des employés</title>
  <link rel="stylesheet" href="../css/employee.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <style>
    .employee-row {
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .employee-row:hover {
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>

<aside class="sidebar">
  <div id="sidebarContainer"></div>
</aside>

<main class="main">
  <header id="headerContainer"></header>
  <main class="app-container">
    <header class="app-header">
      <h1>Employés</h1>
      <div class="actions">
        <button id="addEmployeeBtn" class="btn-primary">Ajouter un employé</button>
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
          <?php foreach ($employees as $emp): ?>
            <tr class="employee-row" data-id="<?= $emp['id'] ?>">
              <td>
                <img 
                  class="avatar" 
                  src="<?= htmlspecialchars($emp['photo'] ?: '../img/default.jpg') ?>" 
                  alt="Photo de <?= htmlspecialchars($emp['nom']) ?>" 
                  loading="lazy"
                >
              </td>
              <td><?= $emp['id'] ?></td>
              <td><?= htmlspecialchars($emp['nom']) ?></td>
              <td><?= htmlspecialchars($emp['poste']) ?></td>
              <td><?= htmlspecialchars($emp['departement']) ?></td>
              <td><?= htmlspecialchars($emp['email']) ?></td>
              <td><?= htmlspecialchars($emp['telephone']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>
</main>

<!-- Modal d'ajout d'employé -->
<div id="modal" class="modal hidden">
  <form id="employeeForm" class="employeeForm">
    <h2>Ajouter un employé</h2>

    <label for="photoUrl">URL Photo :</label>
    <input type="url" name="photoUrl" id="photoUrl" placeholder="Lien de la photo" />

    <label for="name">Nom :</label>
    <input type="text" name="name" id="name" required />

    <label for="position">Poste :</label>
    <input type="text" name="position" id="position" required />

    <label for="department">Département :</label>
    <input type="text" name="department" id="department" required />

    <label for="email">Email :</label>
    <input type="email" name="email" id="email" required />

    <label for="phone">Téléphone :</label>
    <input type="tel" name="phone" id="phone" required />

    <div class="modal-buttons">
      <button type="submit" class="btn-primary">Ajouter</button>
      <button type="button" id="cancelBtn" class="btn-secondary">Annuler</button>
    </div>
  </form>
</div>

<!-- Injection dynamique -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("modal");
  const addBtn = document.getElementById("addEmployeeBtn");
  const cancelBtn = document.getElementById("cancelBtn");
  const form = document.getElementById("employeeForm");

  // Ouvrir le modal
  addBtn.addEventListener("click", () => {
    modal.classList.remove("hidden");
  });

  // Fermer le modal
  cancelBtn.addEventListener("click", () => {
    modal.classList.add("hidden");
    form.reset();
  });

  // Fermer si clic hors modal
  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      modal.classList.add("hidden");
      form.reset();
    }
  });

  // Ajouter un employé
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const data = {
      photo: form.photoUrl.value.trim(),
      name: form.name.value.trim(),
      position: form.position.value.trim(),
      department: form.department.value.trim(),
      email: form.email.value.trim(),
      phone: form.phone.value.trim(),
    };

    fetch("../php/ajouteremployee.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        alert("Employé ajouté !");
        location.reload();
      } else {
        alert("Erreur : " + res.message);
      }
    })
    .catch(err => {
      console.error("Erreur : ", err);
      alert("Erreur réseau");
    });
  });

  // Redirection au clic sur une ligne
  document.querySelectorAll('.employee-row').forEach(row => {
    row.addEventListener('click', () => {
      const id = row.dataset.id;
      window.location.href = `../html/fiche-employe.php?id=${id}`;
    });
  });
});
</script>

<!-- Chargement Header/Sidebar -->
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
