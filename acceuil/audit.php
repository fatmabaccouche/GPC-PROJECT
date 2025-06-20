<?php
require '../php/db.php';

$stmt = $pdo->query("SELECT * FROM audits");
$audits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Audit RH</title>
  <link rel="stylesheet" href="../css/employee.css">
  <link rel="stylesheet" href="../css/sidebar.css">
  <link rel="stylesheet" href="../acceuil/audit.css">
  <script defer src="../acceuil/audit.js"></script>
</head>
<body>
  <!-- Sidebarx -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <main class="app-container">
      <header class="app-header">
        <h1 class="screen-only">Audit & Conformité RH</h1>
        <div class="print-only print-logo">
          <img src="../assets/img/gpc-removebg-preview.png" alt="Logo GPC" class="logo-print">
        </div>
        <div class="actions">
          <button data-filter="all" class="filter-btn active">Tous</button>
          <button data-filter="conforme" class="filter-btn">Conformes</button>
          <button data-filter="non-conforme" class="filter-btn">Non conformes</button>
          <button id="addAuditBtn" class="btn-primary">+ Ajouter un audit</button>
          <button onclick="window.print()" class="btn-secondary"><img src="../assets/img/print.png" alt="Imprimer" class="btn-icon"> Imprimer</button>
          <button onclick="exportExcel()" class="btn-secondary"><img src="../assets/img/excel.png" alt="Excel" class="btn-icon"> Export Excel</button>
        </div>
      </header>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
          <strong>Erreur:</strong> <?= htmlspecialchars($_GET['error']) ?>
        </div>
      <?php endif; ?>

      <section class="cards-grid">
        <?php foreach ($audits as $audit): ?>
          <article class="card" data-status="<?= $audit['statut'] ?>">
            <h3><?= htmlspecialchars($audit['titre']) ?></h3>
            <div class="card-content">
              <p><?= htmlspecialchars($audit['description']) ?></p>
              <ul>
                <?php foreach (json_decode($audit['details'], true) as $detail): ?>
                  <li><span class="icon <?= $detail['type'] ?>">-</span> <?= htmlspecialchars($detail['texte']) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="card-actions">
                <button class="edit-btn" data-id="<?= $audit['id'] ?>"><img src="../assets/img/edit.png" alt="Modifier" class="btn-icon"></button>
                <button class="delete-btn" data-id="<?= $audit['id'] ?>"><img src="../assets/img/delete.png" alt="Supprimer" class="btn-icon"></button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    </main>
  </main>

  <!-- Modal Ajouter -->
  <div class="modal-overlay hidden" id="addModal">
    <div class="modal-content">
      <form action="ajouter-audit.php" method="POST">
        <h2>Ajouter un audit</h2>
        <label>Titre</label>
        <input name="titre" placeholder="Titre" required>
        <label>Description</label>
        <textarea name="description" placeholder="Description"></textarea>
        <label>Statut</label>
        <select name="statut">
          <option value="conforme">Conforme</option>
          <option value="non-conforme">Non conforme</option>
          <option value="mixte">Mixte</option>
        </select>
        <label>Détails (optionnel)</label>
        <textarea name="details" placeholder='Vous pouvez saisir du texte simple ou du JSON: [{"texte":"Texte", "type":"success"}]'></textarea>
        <div class="modal-actions">
          <button type="submit" class="btn-primary">Ajouter</button>
          <button type="button" class="btn-secondary close-modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Modifier -->
  <div class="modal-overlay hidden" id="editModal">
    <div class="modal-content">
      <form action="update-audit.php" method="POST">
        <h2>Modifier un audit</h2>
        <input type="hidden" name="id" id="edit-id">
        <label>Titre</label>
        <input name="titre" id="edit-titre" placeholder="Titre" required>
        <label>Description</label>
        <textarea name="description" id="edit-description" placeholder="Description"></textarea>
        <label>Statut</label>
        <select name="statut" id="edit-statut">
          <option value="conforme">Conforme</option>
          <option value="non-conforme">Non conforme</option>
          <option value="mixte">Mixte</option>
        </select>
        <label>Détails (optionnel)</label>
        <textarea name="details" id="edit-details" placeholder='Vous pouvez saisir du texte simple ou du JSON: [{"texte":"Texte", "type":"success"}]'></textarea>
        <div class="modal-actions">
          <button type="submit" class="btn-primary">Modifier</button>
          <button type="button" class="btn-secondary close-modal">Annuler</button>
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
</body>
</html>
