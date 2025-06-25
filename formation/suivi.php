<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM stagiaires");
    $stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $stagiaires = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Suivi des stagiaires</title>
  <link rel="stylesheet" href="../css/employee.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />

  <!-- Style forcé pour les boutons -->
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
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <main class="main">
    <header id="headerContainer"></header>

    <main class="app-container">
      <header class="app-header">
        <h1>Stagiaires</h1>
        <div class="actions">
          <button id="addStagiaireBtn" class="btn-primary">+ Ajouter un stagiaire</button>
        </div>
      </header>

      <section class="table-wrapper">
        <table class="styled-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nom</th>
              <th>Email</th>
              <th>Département</th>
              <th>Encadrant</th>
              <th>Date début</th>
              <th>Date fin</th>
              <th>CV</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($stagiaires as $stagiaire): ?>
              <tr data-id="<?= $stagiaire['id'] ?>">
                <td><?= $stagiaire['id'] ?></td>
                <td><?= htmlspecialchars($stagiaire['nom']) ?></td>
                <td><?= htmlspecialchars($stagiaire['email']) ?></td>
                <td><?= htmlspecialchars($stagiaire['departement']) ?></td>
                <td><?= htmlspecialchars($stagiaire['encadrant']) ?></td>
                <td><?= $stagiaire['date_debut'] ?></td>
                <td><?= $stagiaire['date_fin'] ?></td>
                <td>
                  <?php if (!empty($stagiaire['cv_url'])): ?>
                    <a href="<?= htmlspecialchars($stagiaire['cv_url']) ?>" target="_blank" class="btn-primary">Voir CV</a>
                  <?php else: ?>
                    <span class="no-cv">Aucun CV</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="action-menu">
                    <button class="btn-secondary" onclick="toggleMenu(this)">⋮</button>
                    <div class="action-menu-content">
                      <a href="#" class="modifier-btn" data-id="<?= $stagiaire['id'] ?>">Modifier</a>
                      <a href="#" class="supprimer-btn" data-id="<?= $stagiaire['id'] ?>">Supprimer</a>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </main>

  <!-- Modal Ajout/Modification -->
  <div id="modal" class="modal-overlay hidden">
    <div class="modal-content">
      <h2 id="modalTitle">Ajouter un stagiaire</h2>
      <form id="stagiaireForm" enctype="multipart/form-data">
        <input type="hidden" name="id" id="stagiaireId" />
        <input type="hidden" name="existing_cv" id="existingCv" />
        <label>Nom</label>
        <input type="text" name="nom" id="nom" required />
        <label>Email</label>
        <input type="email" name="email" id="email" required />
        <label>Département</label>
        <input type="text" name="departement" id="departement" required />
        <label>Encadrant</label>
        <input type="text" name="encadrant" id="encadrant" required />
        <label>Date début</label>
        <input type="date" name="date_debut" id="date_debut" required />
        <label>Date fin</label>
        <input type="date" name="date_fin" id="date_fin" required />
        <label>CV (PDF)</label>
        <input type="file" name="cv" id="cv" accept=".pdf" />
        <div class="modal-actions">
          <button type="submit" class="btn-primary" id="submitBtn">Ajouter</button>
          <button type="button" id="cancelBtn" class="btn-secondary">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function toggleMenu(button) {
      const menu = button.nextElementSibling;
      document.querySelectorAll(".action-menu-content").forEach(el => {
        if (el !== menu) el.parentElement.classList.remove("show");
      });
      button.parentElement.classList.toggle("show");
    }

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".action-menu")) {
        document.querySelectorAll(".action-menu").forEach(menu => menu.classList.remove("show"));
      }
    });

    const modal = document.getElementById("modal");
    const form = document.getElementById("stagiaireForm");
    const addBtn = document.getElementById("addStagiaireBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const modalTitle = document.getElementById("modalTitle");
    const submitBtn = document.getElementById("submitBtn");

    // Ouvrir modal ajout
    addBtn.addEventListener("click", () => {
      modalTitle.textContent = "Ajouter un stagiaire";
      submitBtn.textContent = "Ajouter";
      form.reset();
      document.getElementById("stagiaireId").value = "";
      document.getElementById("existingCv").value = "";
      modal.classList.remove("hidden");
    });

    // Fermer modal
    cancelBtn.addEventListener("click", () => {
      modal.classList.add("hidden");
      form.reset();
    });

    // Supprimer stagiaire
    document.querySelectorAll(".supprimer-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const id = btn.getAttribute("data-id");
        if (confirm("Supprimer ce stagiaire ?")) {
          fetch(`../php/supprimer-stagiaire.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                alert("Stagiaire supprimé.");
                location.reload();
              } else {
                alert("Erreur : " + data.message);
              }
            })
            .catch(() => alert("Erreur réseau lors de la suppression."));
        }
      });
    });

    // Ouvrir modal modification
    document.querySelectorAll(".modifier-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const id = btn.getAttribute("data-id");
        fetch(`../php/modifier-stagiaire.php?id=${id}`)
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              const stagiaire = data.stagiaire;
              modalTitle.textContent = "Modifier le stagiaire";
              submitBtn.textContent = "Modifier";
              document.getElementById("stagiaireId").value = stagiaire.id;
              document.getElementById("nom").value = stagiaire.nom;
              document.getElementById("email").value = stagiaire.email;
              document.getElementById("departement").value = stagiaire.departement;
              document.getElementById("encadrant").value = stagiaire.encadrant;
              document.getElementById("date_debut").value = stagiaire.date_debut;
              document.getElementById("date_fin").value = stagiaire.date_fin;
              document.getElementById("existingCv").value = stagiaire.cv_url ?? "";
              document.getElementById("cv").value = "";
              modal.classList.remove("hidden");
            } else {
              alert("Erreur : " + data.message);
            }
          })
          .catch(() => alert("Erreur réseau lors de la récupération du stagiaire."));
      });
    });

    // Gestion submit (ajout ou modification)
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const isUpdate = !!formData.get("id");

      let url = isUpdate ? "../php/modifier-stagiaire.php" : "../php/ajouterstagiaire.php";

      fetch(url, {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert(isUpdate ? "Stagiaire modifié avec succès !" : "Stagiaire ajouté avec succès !");
          location.reload();
        } else {
          alert("Erreur : " + data.message);
        }
      })
      .catch(() => {
        alert("Erreur réseau lors de l'envoi du formulaire.");
      });
    });

    // Charger composants sidebar & header
    fetch("../component/header-icons.html").then(res => res.text()).then(html => {
      document.getElementById("headerContainer").innerHTML = html;
    });
    fetch("../component/sidebar-button.html").then(res => res.text()).then(html => {
      document.getElementById("sidebarContainer").innerHTML = html;
    });
  </script>

  <script src="../js/sidebar.js"></script>
</body>
</html>
