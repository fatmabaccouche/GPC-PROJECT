<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Documents & Procédures RH</title>
  <link rel="stylesheet" href="../css/employee.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <link rel="stylesheet" href="documents.css" />
  <script defer src="documents.js"></script>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <!-- Main content -->
  <main class="main">
    <header id="headerContainer"></header>

    <main class="app-container">
      <header class="app-header">
        <h1>Documents & Procédures RH</h1>
        <div class="actions">
          <div class="filters-group">
            <select id="categoryFilter" class="filter-select">
              <option value="all">Toutes les catégories</option>
              <option value="recrutement">Recrutement</option>
              <option value="formation">Formation</option>
              <option value="paie">Paie</option>
              <option value="teletravail">Télétravail</option>
              <option value="procedures">Procédures</option>
              <option value="autre">Autre</option>
            </select>
            <input type="text" id="searchInput" placeholder="Rechercher un document..." class="search-input" />
          </div>
          <div class="export-group">
            <button id="addDocumentBtn" class="btn-primary">
              <img src="../assets/img/add.png" alt="Ajouter" class="btn-icon"> Ajouter un document
            </button>
          </div>
        </div>
      </header>

      <section class="documents-grid" id="documentsGrid">
        <!-- Les cartes de documents seront injectées ici dynamiquement -->
      </section>
    </main>
  </main>

  <!-- Modal Ajouter Document -->
  <div class="modal-overlay hidden" id="addDocumentModal">
    <div class="modal-content">
      <h2>Ajouter un document</h2>
      <form id="addDocumentForm" enctype="multipart/form-data">
        <label>Titre</label>
        <input type="text" name="titre" id="titre">

        <label>Catégorie</label>
        <select name="categorie" id="categorie">
          <option value="">Sélectionner une catégorie</option>
          <option value="recrutement">Recrutement</option>
          <option value="formation">Formation</option>
          <option value="paie">Paie</option>
          <option value="teletravail">Télétravail</option>
          <option value="procedures">Procédures</option>
          <option value="autre">Autre</option>
        </select>

        <label>Type de fichier</label>
        <select name="type" id="type">
          <option value="">Sélectionner un type</option>
          <option value="pdf">PDF</option>
          <option value="word">Word</option>
          <option value="excel">Excel</option>
          <option value="autre">Autre</option>
        </select>

        <label>Description</label>
        <textarea name="description" id="description" placeholder="Description du document..."></textarea>

        <label>Fichier</label>
        <input type="file" name="fichier" id="fichier" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.png">
        <small>Formats acceptés: PDF, Word, Excel, Images, Texte</small>

        <div class="modal-actions">
          <button type="submit" class="btn-primary">Ajouter</button>
          <button type="button" class="btn-secondary close-modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Modifier Document -->
  <div class="modal-overlay hidden" id="editDocumentModal">
    <div class="modal-content">
      <h2>Modifier le document</h2>
      <form id="editDocumentForm" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit-id">

        <label>Titre</label>
        <input type="text" name="titre" id="edit-titre">

        <label>Catégorie</label>
        <select name="categorie" id="edit-categorie">
          <option value="recrutement">Recrutement</option>
          <option value="formation">Formation</option>
          <option value="paie">Paie</option>
          <option value="teletravail">Télétravail</option>
          <option value="procedures">Procédures</option>
          <option value="autre">Autre</option>
        </select>

        <label>Type de fichier</label>
        <select name="type" id="edit-type">
          <option value="pdf">PDF</option>
          <option value="word">Word</option>
          <option value="excel">Excel</option>
          <option value="autre">Autre</option>
        </select>

        <label>Description</label>
        <textarea name="description" id="edit-description" placeholder="Description du document..."></textarea>

        <label>Remplacer le fichier (optionnel)</label>
        <input type="file" name="fichier" id="edit-fichier" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.png">
        <small>Laissez vide pour garder le fichier actuel</small>

        <div class="modal-actions">
          <button type="submit" class="btn-primary">Modifier</button>
          <button type="button" class="btn-secondary close-modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Aperçu Document -->
  <div class="modal-overlay hidden" id="previewDocumentModal">
    <div class="modal-content modal-large">
      <div class="modal-header">
        <h2 id="preview-title">Aperçu du document</h2>
        <button class="close-modal btn-icon-only">×</button>
      </div>
      <div class="modal-body">
        <div id="preview-content">
          <!-- Le contenu de l'aperçu sera injecté ici -->
        </div>
        <div class="preview-actions">
          <button id="downloadBtn" class="btn-primary">
            <img src="../assets/img/download.png" alt="Télécharger" class="btn-icon"> Télécharger
          </button>
        </div>
      </div>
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
  <script src="../acceuil/documents.js"></script>
</body>
</html>
