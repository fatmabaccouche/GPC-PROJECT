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
</head>
<body>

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
          <tr>
            <td>
              <a href="../html/fiche-employe.php?id=<?= $emp['id'] ?>">
                <img 
                  class="avatar" 
                  src="<?= htmlspecialchars($emp['photo'] ?: '../img/default.jpg') ?>" 
                  alt="Photo de <?= htmlspecialchars($emp['nom']) ?>" 
                  loading="lazy"
                  style="cursor: pointer;"
                >
              </a>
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
</body>
</html>
