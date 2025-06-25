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
          <?php if (strpos($_GET['error'], 'Column not found') !== false || strpos($_GET['error'], 'date_audit') !== false): ?>
            <br><br>
            <a href="setup-audit-complete.php" style="background: #16a34a; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold;">
              🔧 Configurer automatiquement
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <section class="cards-grid">
        <?php foreach ($audits as $audit): ?>
          <article class="card" data-status="<?= $audit['statut'] ?>">
            <h3><?= htmlspecialchars($audit['titre']) ?></h3>
            <div class="card-content">
              <p><?= htmlspecialchars($audit['description']) ?></p>

              <?php if (!empty($audit['date_audit']) || !empty($audit['date_echeance'])): ?>
                <div class="audit-dates" style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 6px; font-size: 0.9em;">
                  <?php if (!empty($audit['date_audit'])): ?>
                    <div style="margin-bottom: 5px;">
                      <strong>Date audit:</strong> <?= date('d/m/Y', strtotime($audit['date_audit'])) ?>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($audit['date_echeance'])): ?>
                    <div style="margin-bottom: 5px;">
                      <?php
                        $daysUntil = (strtotime($audit['date_echeance']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                        $urgenceClass = '';
                        $urgenceText = '';
                        if ($daysUntil <= 1) {
                          $urgenceClass = 'style="color: #dc2626; font-weight: bold;"';
                          $urgenceText = 'URGENT - ';
                        } elseif ($daysUntil <= 3) {
                          $urgenceClass = 'style="color: #d97706; font-weight: bold;"';
                          $urgenceText = 'IMPORTANT - ';
                        }
                      ?>
                      <span <?= $urgenceClass ?>>
                        <strong><?= $urgenceText ?>À terminer avant:</strong> <?= date('d/m/Y', strtotime($audit['date_echeance'])) ?>
                        <?php if ($daysUntil <= 7): ?>
                          (<?= ceil($daysUntil) ?> jour<?= $daysUntil > 1 ? 's' : '' ?>)
                        <?php endif; ?>
                      </span>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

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
        <h2 class="form-full-width">Ajouter un audit</h2>

        <div class="form-grid">
          <div class="form-column">
            <label>Titre</label>
            <input name="titre" placeholder="Titre" required>

            <label>Description</label>
            <textarea name="description" placeholder="Description" rows="4"></textarea>

            <label>Statut</label>
            <select name="statut">
              <option value="Planifié">Planifié</option>
              <option value="En cours">En cours</option>
              <option value="Terminé">Terminé</option>
            </select>
          </div>

          <div class="form-column">
            <div class="date-fields-grid">
              <div class="date-field">
                <label>Date de l'audit</label>
                <input type="date" name="date_audit" required>
              </div>
              <div class="date-field">
                <label>Date limite (échéance)</label>
                <input type="date" name="date_echeance" required>
              </div>
            </div>

            <label>Détails (optionnel)</label>
            <textarea name="details" placeholder='Vous pouvez saisir du texte simple ou du JSON: [{"texte":"Texte", "type":"success"}]' rows="4"></textarea>
          </div>
        </div>

        <div class="modal-actions form-full-width">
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
        <h2 class="form-full-width">Modifier un audit</h2>
        <input type="hidden" name="id" id="edit-id">

        <div class="form-grid">
          <div class="form-column">
            <label>Titre</label>
            <input name="titre" id="edit-titre" placeholder="Titre" required>

            <label>Description</label>
            <textarea name="description" id="edit-description" placeholder="Description" rows="4"></textarea>

            <label>Statut</label>
            <select name="statut" id="edit-statut">
              <option value="Planifié">Planifié</option>
              <option value="En cours">En cours</option>
              <option value="Terminé">Terminé</option>
            </select>
          </div>

          <div class="form-column">
            <div class="date-fields-grid">
              <div class="date-field">
                <label>Date de l'audit</label>
                <input type="date" name="date_audit" id="edit-date-audit" required>
              </div>
              <div class="date-field">
                <label>Date limite (échéance)</label>
                <input type="date" name="date_echeance" id="edit-date-echeance" required>
              </div>
            </div>

            <label>Détails (optionnel)</label>
            <textarea name="details" id="edit-details" placeholder='Vous pouvez saisir du texte simple ou du JSON: [{"texte":"Texte", "type":"success"}]' rows="4"></textarea>
          </div>
        </div>

        <div class="modal-actions form-full-width">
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
