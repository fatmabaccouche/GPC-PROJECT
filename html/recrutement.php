<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Recrutement RH - Gestion des candidatures</title>
  <link rel="stylesheet" href="../css/recrutement.css">
  <link rel="stylesheet" href="../css/sidebar.css">

  <!-- Style forcé pour les en-têtes de tableau - Couleur identique au bouton -->
  <style>
    .styled-table thead tr {
      background: #244e92 !important;
      color: white !important;
    }

    .styled-table thead th {
      background: #244e92 !important;
      color: white !important;
      font-weight: 700 !important;
      text-align: left !important;
    }

    .styled-table th {
      background: #244e92 !important;
      color: white !important;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div id="sidebarContainer"></div>
  </div>

  <!-- Contenu principal -->
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <main class="app-container">
      <header class="app-header">
        <h1>Gestion des candidatures - Recrutement RH</h1>
        <div class="actions">
          <!-- Actions si nécessaire -->
        </div>
      </header>

      <!-- Bouton -->
      <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <button id="openModalBtn" class="add-btn">Ajouter Candidat</button>
      </div>

      <!-- Modale -->
      <div id="addModal" class="modal">
        <div class="modal-content">
          <span class="close">&times;</span>
          <h2>Ajouter un Candidat</h2>
          <form id="addCandidateForm">
            <input type="text" name="nom" placeholder="Nom complet" required />
            <input type="text" name="poste" placeholder="Poste" required />
            <input type="tel" name="telephone" placeholder="Téléphone" required />
            <input type="url" name="cv" placeholder="URL du CV (PDF)" required />

            <!-- Nouveaux champs -->
            <label for="date_candidature">Date de Candidature :</label>
            <input type="date" id="date_candidature" name="date_candidature" required />

            <label for="date_entree">Date d'Entrée :</label>
            <input type="date" id="date_entree" name="date_entree" required />

            <input type="hidden" name="statut" value="En attente" />
            <input type="hidden" name="entretien" value="Non planifié" />
            <button type="submit">Ajouter</button>
          </form>
        </div>
      </div>

      <!-- Recherche -->
      <input type="search" id="searchInput" placeholder="Rechercher un candidat..." />

      <!-- Tableau -->
      <div class="table-wrapper">
        <table class="styled-table">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Poste</th>
              <th>Téléphone</th>
              <th>CV</th>
              <th>Statut</th>
            <th>Date Candidature</th>
              <th>Date Entrée</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="candidatesTableBody">
            <!-- Contenu dynamique -->
          </tbody>
        </table>
      </div>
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

  <script src="../js/recrutement.js"></script>
  <script src="../js/sidebar.js"></script>
</body>
</html>
