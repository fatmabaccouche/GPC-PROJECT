<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Priorité du jour</title>
  <link rel="stylesheet" href="../css/employee.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <link rel="stylesheet" href="../css/priorite.css" />
</head>

<body>
  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <!-- Contenu principal -->
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>
    
    <!-- Container principal -->
    <main class="app-container">
      <!-- Header de l'application -->
      <header class="app-header">
        <h1>Priorité du jour</h1>
        <div class="actions">
          <button id="addTaskBtn" class="btn-primary">
            <img src="../assets/img/add.png" alt="Ajouter" class="btn-icon"> Ajouter une tâche
          </button>
          <button id="markAllDoneBtn" class="btn-secondary">
            <img src="../assets/img/done.png" alt="Valider" class="btn-icon"> Tout marquer comme fait
          </button>
          <button id="clearAllBtn" class="btn-danger">
            <img src="../assets/img/delete.png" alt="Supprimer" class="btn-icon"> Vider la liste
          </button>
        </div>
      </header>

      <!-- Statistiques -->
      <div class="stats-container">
        <div class="stat-card">
          <div class="stat-icon">📋</div>
          <div class="stat-info">
            <div class="stat-number" id="total-tasks">0</div>
            <div class="stat-label">Total des tâches</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">✓</div>
          <div class="stat-info">
            <div class="stat-number" id="completed-tasks">0</div>
            <div class="stat-label">Terminées</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">○</div>
          <div class="stat-info">
            <div class="stat-number" id="pending-tasks">0</div>
            <div class="stat-label">En attente</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">%</div>
          <div class="stat-info">
            <div class="stat-number" id="progress-percent">0%</div>
            <div class="stat-label">Progression</div>
          </div>
        </div>
      </div>

      <!-- Filtres -->
      <div class="filters-container">
        <div class="filter-group">
          <label for="module-filter">Module :</label>
          <select id="module-filter">
            <option value="all">Tous les modules</option>
            <option value="audit">Audit</option>
            <option value="formation">Formation</option>
            <option value="evenement">Événement</option>
            <option value="documents">Documents</option>
            <option value="stagiaires">Stagiaires</option>
            <option value="recrutement">Recrutement</option>
            <option value="manuel">Manuel</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="status-filter">Statut :</label>
          <select id="status-filter">
            <option value="all">Tous</option>
            <option value="en attente">En attente</option>
            <option value="terminee">Terminées</option>
          </select>
        </div>
      </div>

      <!-- Liste des tâches -->
      <div class="tasks-container">
        <div id="tasks-grid" class="tasks-grid">
          <!-- Tâches insérées dynamiquement -->
        </div>
      </div>
    </div>
  </main>

  <!-- Modal d'ajout/modification de tâche -->
  <div id="taskModal" class="modal-overlay hidden">
    <div class="modal-content">
      <h2 id="modal-title">Ajouter une tâche</h2>
      <form id="taskForm">
        <input type="hidden" id="task-id">

        <label for="task-module">Module source</label>
        <select id="task-module">
          
          <option value="audit">Audit</option>
          <option value="formation">Formation</option>
          <option value="evenement">Événement</option>
          <option value="documents">Documents</option>
          <option value="stagiaires">Stagiaires</option>
          <option value="recrutement">Recrutement</option>
        </select>

        <label for="task-title">Titre de la tâche *</label>
        <input type="text" id="task-title" required>

        <label for="task-description">Description</label>
        <textarea id="task-description" rows="3"></textarea>
        
        <div class="modal-actions">
          <button type="button" class="btn-secondary close-modal">Annuler</button>
          <button type="submit" class="btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

    </main>
  </main>

  <!-- Injections dynamiques -->
  <script>
    
    // Injecte la sidebar
    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;
        const buttons = document.querySelectorAll('.sidebar button');
        buttons.forEach(btn => {
          btn.addEventListener('click', () => {
            console.log('Bouton cliqué:', btn.textContent);
          });
        });
      });

    // Ouvre le modal d'ajout de tâche
    document.getElementById('addTaskBtn').addEventListener('click', function() {
      document.getElementById('taskForm').reset();
      document.getElementById('taskModal').classList.remove('hidden');
      document.getElementById('modal-title').textContent = 'Ajouter une tâche';
    });
    // Ferme le modal
    document.querySelectorAll('.close-modal').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('taskModal').classList.add('hidden');
      });
    });
    // Fermer modal avec Échap
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.getElementById('taskModal').classList.add('hidden');
      }
    });
    // Fermer modal si clic sur overlay
    document.getElementById('taskModal').addEventListener('click', function(e) {
      if (e.target.classList.contains('modal-overlay')) {
        document.getElementById('taskModal').classList.add('hidden');
      }
    });
  </script>
  <script src="../js/sidebar.js"></script>
  <script src="../js/priorite.js"></script>
</body>
</html>
