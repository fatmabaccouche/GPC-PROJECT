// === Priorité - Tableau de bord centralisé RH ===

// Variables globales
let tasks = [];
const API_BASE = '../php/priorites_api.php';

// Éléments DOM
const tasksGrid = document.getElementById('tasks-grid');
const taskModal = document.getElementById('taskModal');
const taskForm = document.getElementById('taskForm');
const modalTitle = document.getElementById('modal-title');

// Filtres
const moduleFilter = document.getElementById('module-filter');
const statusFilter = document.getElementById('status-filter');

// Statistiques
const totalTasksEl = document.getElementById('total-tasks');
const completedTasksEl = document.getElementById('completed-tasks');
const pendingTasksEl = document.getElementById('pending-tasks');
const progressPercentEl = document.getElementById('progress-percent');

// Variables globales
let editingTaskId = null;

// Initialisation
document.addEventListener('DOMContentLoaded', () => {
  loadTasks();
  loadStats();
  attachEventListeners();

  // Synchronisation automatique au chargement (silencieuse)
  autoSync();
});

// Synchronisation automatique silencieuse
async function autoSync() {
  try {
    const response = await fetch(`${API_BASE}?action=sync`);
    const data = await response.json();

    if (data.success) {
      // Recharger les données après la synchronisation
      loadTasks();
      loadStats();
    }
  } catch (error) {
    // Synchronisation silencieuse - ne pas afficher d'erreur
    console.log('Synchronisation automatique échouée:', error);
  }
}

// Charger les tâches depuis la base de données
async function loadTasks() {
  try {
    const moduleParam = moduleFilter.value !== 'all' ? `&module=${moduleFilter.value}` : '';
    const statusParam = statusFilter.value !== 'all' ? `&statut=${statusFilter.value}` : '';

    const response = await fetch(`${API_BASE}?action=list${moduleParam}${statusParam}`);
    const data = await response.json();

    if (data.success) {
      tasks = data.priorites;
      displayTasks();
    } else {
      showNotification('Erreur lors du chargement des tâches', 'error');
    }
  } catch (error) {
    console.error('Erreur:', error);
    showNotification('Erreur de connexion', 'error');
  }
}

// Charger les statistiques
async function loadStats() {
  try {
    const response = await fetch(`${API_BASE}?action=stats`);
    const data = await response.json();

    if (data.success) {
      const stats = data.stats;
      totalTasksEl.textContent = stats.total;
      completedTasksEl.textContent = stats.completed;
      pendingTasksEl.textContent = stats.pending;
      progressPercentEl.textContent = `${stats.progress}%`;
    }
  } catch (error) {
    console.error('Erreur stats:', error);
  }
}

// Afficher les tâches
function displayTasks() {
  if (tasks.length === 0) {
    tasksGrid.innerHTML = `
      <div class="empty-message">
        <h3>Aucune tâche trouvée</h3>
        <p>Ajoutez une nouvelle tâche ou modifiez les filtres</p>
      </div>
    `;
    return;
  }

  tasksGrid.innerHTML = tasks.map((task, index) => `
    <div class="task-card ${task.statut === 'terminee' ? 'completed' : ''}"
         data-id="${task.id}"
         style="animation-delay: ${index * 0.1}s">

      <div class="task-header">
        <input type="checkbox"
               class="task-checkbox"
               ${task.statut === 'terminee' ? 'checked' : ''}
               onchange="toggleTask(${task.id})"
               aria-label="Marquer la tâche '${task.titre}' comme terminée">

        <div class="task-actions">
          <button class="task-action-btn" onclick="editTask(${task.id})" title="Modifier">
            <img src="../assets/img/edit.png" alt="Modifier">
          </button>
          <button class="task-action-btn" onclick="deleteTask(${task.id})" title="Supprimer">
            <img src="../assets/img/delete.png" alt="Supprimer">
          </button>
        </div>
      </div>

      <div class="task-content">
        <div class="task-title">${task.titre}</div>
        ${task.description ? `<div class="task-description">${task.description}</div>` : ''}

        <div class="task-meta">
          <span class="task-module">${getModuleLabel(task.source_module)}</span>
          <div class="task-date">${formatDate(task.date_ajout)}</div>
        </div>
      </div>
    </div>
  `).join('');
}

// Basculer l'état d'une tâche
async function toggleTask(id) {
  try {
    const task = tasks.find(t => t.id === id);
    if (!task) return;

    const newStatus = task.statut === 'en attente' ? 'terminee' : 'en attente';

    const response = await fetch(`${API_BASE}?action=update&id=${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ statut: newStatus })
    });

    const data = await response.json();
    if (data.success) {
      task.statut = newStatus;
      displayTasks();
      loadStats();
      showNotification(`Tâche ${newStatus === 'terminee' ? 'terminée' : 'remise en attente'} !`, 'success');
    }
  } catch (error) {
    console.error('Erreur:', error);
    showNotification('Erreur lors de la mise à jour', 'error');
  }
}

// Ajouter une nouvelle tâche
function addTask() {
  editingTaskId = null;
  modalTitle.textContent = "Ajouter une tâche";
  taskForm.reset();
  taskModal.classList.remove('hidden');
}

// Modifier une tâche
function editTask(id) {
  const task = tasks.find(t => t.id === id);
  if (task) {
    editingTaskId = id;
    modalTitle.textContent = "Modifier la tâche";

    document.getElementById('task-id').value = task.id;
    document.getElementById('task-module').value = task.source_module;
    document.getElementById('task-title').value = task.titre;
    document.getElementById('task-description').value = task.description || '';

    taskModal.classList.remove('hidden');
  }
}

// Supprimer une tâche
async function deleteTask(id) {
  const task = tasks.find(t => t.id === id);
  if (task && confirm(`Êtes-vous sûr de vouloir supprimer la tâche "${task.titre}" ?`)) {
    try {
      const response = await fetch(`${API_BASE}?action=delete&id=${id}`, {
        method: 'DELETE'
      });

      const data = await response.json();
      if (data.success) {
        loadTasks();
        loadStats();
        showNotification(`Tâche "${task.titre}" supprimée`, 'success');
      }
    } catch (error) {
      console.error('Erreur:', error);
      showNotification('Erreur lors de la suppression', 'error');
    }
  }
}

// Marquer toutes les tâches comme terminées
async function markAllDone() {
  const pendingTasks = tasks.filter(task => task.statut === 'en attente');

  if (pendingTasks.length === 0) {
    showNotification('Toutes les tâches sont déjà terminées !', 'info');
    return;
  }

  if (confirm(`Marquer ${pendingTasks.length} tâche(s) comme terminée(s) ?`)) {
    try {
      for (const task of pendingTasks) {
        await fetch(`${API_BASE}?action=update&id=${task.id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ statut: 'terminee' })
        });
      }

      loadTasks();
      loadStats();
      showNotification('Toutes les tâches ont été marquées comme terminées !', 'success');
    } catch (error) {
      console.error('Erreur:', error);
      showNotification('Erreur lors de la mise à jour', 'error');
    }
  }
}

// Vider la liste
async function clearAll() {
  if (tasks.length === 0) {
    showNotification('La liste est déjà vide !', 'info');
    return;
  }

  if (confirm(`Supprimer toutes les ${tasks.length} tâche(s) ?`)) {
    try {
      for (const task of tasks) {
        await fetch(`${API_BASE}?action=delete&id=${task.id}`, {
          method: 'DELETE'
        });
      }

      loadTasks();
      loadStats();
      showNotification('Toutes les tâches ont été supprimées !', 'success');
    } catch (error) {
      console.error('Erreur:', error);
      showNotification('Erreur lors de la suppression', 'error');
    }
  }
}

// Obtenir l'icône du module (supprimé - plus d'emojis)
function getModuleIcon() {
  // Plus d'emojis - retourne une chaîne vide
  return '';
}

// Obtenir le libellé du module
function getModuleLabel(module) {
  const labels = {
    audit: 'Audit',
    formation: 'Formation',
    evenement: 'Événement',
    documents: 'Documents',
    stagiaires: 'Stagiaires',
    recrutement: 'Recrutement',
    manuel: 'Manuel'
  };
  return labels[module] || module;
}

// Formater la date
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
}

// Afficher une notification
function showNotification(message, type = 'info') {
  const notification = document.createElement('div');
  notification.className = `notification notification-${type} show`;
  notification.textContent = message;

  document.body.appendChild(notification);

  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => {
      if (document.body.contains(notification)) {
        document.body.removeChild(notification);
      }
    }, 300);
  }, 3000);
}

// Synchroniser avec les autres modules
async function syncPriorities() {
  try {
    const syncBtn = document.getElementById('syncBtn');
    const originalText = syncBtn.innerHTML;

    // Afficher le loading
    syncBtn.innerHTML = '<img src="../assets/img/synch.png" alt="Synchroniser" class="btn-icon"> Synchronisation...';
    syncBtn.disabled = true;

    const response = await fetch(`${API_BASE}?action=sync`);
    const data = await response.json();

    if (data.success) {
      showNotification('Synchronisation effectuée ! Nouvelles tâches urgentes ajoutées.', 'success');
      loadTasks();
      loadStats();
    } else {
      showNotification('Erreur lors de la synchronisation', 'error');
    }

    // Restaurer le bouton
    syncBtn.innerHTML = originalText;
    syncBtn.disabled = false;

  } catch (error) {
    console.error('Erreur:', error);
    showNotification('Erreur de connexion lors de la synchronisation', 'error');

    // Restaurer le bouton en cas d'erreur
    const syncBtn = document.getElementById('syncBtn');
    syncBtn.innerHTML = '<img src="../assets/img/synch.png" alt="Synchroniser" class="btn-icon"> Synchroniser';
    syncBtn.disabled = false;
  }
}

// Attacher les événements
function attachEventListeners() {
  // Boutons principaux
  document.getElementById('addTaskBtn').addEventListener('click', addTask);
  document.getElementById('syncBtn').addEventListener('click', syncPriorities);
  document.getElementById('markAllDoneBtn').addEventListener('click', markAllDone);
  document.getElementById('clearAllBtn').addEventListener('click', clearAll);

  // Filtres
  moduleFilter.addEventListener('change', () => {
    loadTasks();
  });

  statusFilter.addEventListener('change', () => {
    loadTasks();
  });

  // Formulaire de tâche
  taskForm.addEventListener('submit', handleTaskSubmit);

  // Fermer les modals
  document.addEventListener('click', (e) => {
    if (e.target.classList.contains('close-modal') || e.target.classList.contains('modal-overlay')) {
      taskModal.classList.add('hidden');
    }
  });

  // Fermer modal avec Échap
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      taskModal.classList.add('hidden');
    }
  });
}

// Gérer la soumission du formulaire
async function handleTaskSubmit(e) {
  e.preventDefault();

  const taskData = {
    source_module: document.getElementById('task-module').value,
    titre: document.getElementById('task-title').value.trim(),
    description: document.getElementById('task-description').value.trim(),
    statut: 'en attente'
  };

  if (!taskData.titre) {
    showNotification('Le titre de la tâche est obligatoire', 'error');
    return;
  }

  try {
    if (editingTaskId) {
      // Modification
      const response = await fetch(`${API_BASE}?action=update&id=${editingTaskId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(taskData)
      });

      const data = await response.json();
      if (data.success) {
        showNotification('Tâche modifiée avec succès !', 'success');
      }
    } else {
      // Ajout
      const response = await fetch(`${API_BASE}?action=add`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(taskData)
      });

      const data = await response.json();
      if (data.success) {
        showNotification('Nouvelle tâche ajoutée !', 'success');
      }
    }

    taskModal.classList.add('hidden');
    loadTasks();
    loadStats();
    taskForm.reset();
  } catch (error) {
    console.error('Erreur:', error);
    showNotification('Erreur lors de la sauvegarde', 'error');
  }
}
