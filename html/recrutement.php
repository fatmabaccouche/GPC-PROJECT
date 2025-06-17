<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Recrutement RH - Gestion des candidatures</title>
  <link rel="stylesheet" href="../css/recrutement.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <style>
    .hidden {
      display: none;
    }

    form#addCandidateForm {
      margin: 20px 0;
      padding: 20px;
      background: #f9f9f9;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    form#addCandidateForm input {
      display: block;
      width: 100%;
      margin: 10px 0;
      padding: 10px;
    }

    .form-buttons {
      display: flex;
      gap: 10px;
    }

    .form-buttons button {
      padding: 10px 20px;
      cursor: pointer;
    }

    .add-btn {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 5px;
      cursor: pointer;
      margin-bottom: 15px;
    }

    .add-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div id="sidebarContainer"></div>
  </div>

  <!-- Contenu principal -->
  <div class="main">
    <!-- Header -->
    <div id="headerContainer"></div>

    <div class="container">
      <h1>Gestion des candidatures</h1>

      <!-- Bouton pour ouvrir le modal -->
      <button id="openFormBtn" class="add-btn">Ajouter un candidat</button>

      <!-- Barre de recherche -->
      <input type="search" id="searchInput" placeholder="Rechercher un candidat..." />

      <!-- Tableau des candidats -->
      <table>
        <thead>
          <tr>
            <th>Nom</th>
            <th>Poste</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>CV</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="candidatesTableBody">
          <!-- Rempli par JS -->
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div id="modal" class="modal-overlay hidden">
      <div class="modal-content">
        <h2>Ajouter un candidat</h2>
        <form id="addCandidateForm">
          <label>Nom complet</label>
          <input type="text" id="name" name="name" required />
          <label>Poste</label>
          <input type="text" id="position" name="position" required />
          <label>Email</label>
          <input type="email" id="email" name="email" required />
          <label>Téléphone</label>
          <input type="tel" id="phone" name="phone" required />
          <label>Lien vers le CV</label>
          <input type="url" id="cvUrl" name="cvUrl" required />
          <div class="modal-actions">
            <button type="submit" class="btn-primary">Ajouter</button>
            <button type="button" id="cancelBtn" class="btn-secondary">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Scripts dynamiques -->
  <script>
    // Chargement du header
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    // Chargement de la sidebar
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

  <script src="../js/recrutement.js"></script>
</body>
</html>
