<!DOCTYPE html>
<html>
<head>
 
  <title>Recrutement RH - Gestion des candidatures</title>
  <link rel="stylesheet" href="../css/recrutement.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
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
    <h1>Gestion des candidatures - Recrutement RH</h1>

    <!-- Formulaire ajout candidat -->
    <form id="addCandidateForm" autocomplete="off">
      <input type="text" name="nom" placeholder="Nom complet" required />
      <input type="text" name="poste" placeholder="Poste" required />
      <input type="tel" name="telephone" placeholder="Téléphone" required />
      <input type="url" name="cv" placeholder="URL du CV (PDF)" required />
      <input type="hidden" name="statut" value="En attente" />
      <input type="hidden" name="entretien" value="Non planifié" />
      <button type="submit">Ajouter Candidat</button>
    </form>

    <!-- Recherche -->
    <input type="search" id="searchInput" placeholder="Rechercher un candidat..." aria-label="Recherche candidats" />

    <!-- Tableau candidats -->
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
        <!-- Dynamique -->
      </tbody>
    </table>
  </div>

   <!-- Injections dynamiques -->
  <script>
    // Header
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    // Sidebar
    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;

        // Activation du bouton actif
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