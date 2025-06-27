const API_BASE = '../php/priorites_api.php';

const tasksGrid = document.getElementById('tasks-grid');
const taskForm = document.getElementById('taskForm');
const taskTitleInput = document.getElementById('task-title');
const taskDescInput = document.getElementById('task-description');
const taskModuleSelect = document.getElementById('task-module');
const taskIdInput = document.getElementById('task-id');

document.addEventListener('DOMContentLoaded', () => {
  loadTasks();
  taskForm.addEventListener('submit', handleTaskSubmit);

  document.getElementById('markAllDoneBtn').addEventListener('click', handleMarkAllDone);
  document.getElementById('clearAllBtn').addEventListener('click', handleClearAll);
});

// Charge les tâches depuis l'API
async function loadTasks() {
  try {
    const res = await fetch(`${API_BASE}?action=list`);
    const data = await res.json();
    if (data.success) {
      displayTasks(data.priorites);
      updateStats(data.priorites);
    } else {
      tasksGrid.innerHTML = '<p>Erreur lors du chargement des tâches.</p>';
    }
  } catch (e) {
    console.error(e);
    tasksGrid.innerHTML = '<p>Erreur réseau.</p>';
  }
}

// Affiche les tâches dans la grille
function displayTasks(tasks) {
  if (!tasks.length) {
    tasksGrid.innerHTML = '<p>Aucune tâche pour le moment.</p>';
    return;
  }

  tasksGrid.innerHTML = tasks.map(task => `
    <div class="task-card ${task.statut === 'terminee' ? 'completed' : ''}" data-id="${task.id}">
      <div class="task-header">
        <input type="checkbox" ${task.statut === 'terminee' ? 'checked' : ''} onchange="toggleTask(${task.id}, this.checked)" />
        <div class="task-content">
          <div class="task-title">${escapeHtml(task.titre)}</div>
          <div class="task-module"><em>Module : ${escapeHtml(task.module)}</em></div>
          ${task.description ? `<div class="task-description">${escapeHtml(task.description)}</div>` : ''}
        </div>
        <button class="task-action-btn edit-btn" onclick="openEditTask(${task.id})" title="Modifier">✎</button>
        <button class="task-action-btn delete-btn" onclick="deleteTask(${task.id})" title="Supprimer">✖</button>
      </div>
    </div>
  `).join('');
}

// Échappe le texte pour éviter l'injection HTML
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Ouvre le modal et pré-remplit pour modifier une tâche
async function openEditTask(id) {
  try {
    const res = await fetch(`${API_BASE}?action=list`);
    const data = await res.json();
    if (data.success) {
      const task = data.priorites.find(t => t.id === id);
      if (!task) {
        alert("Tâche non trouvée");
        return;
      }
      taskIdInput.value = task.id;
      taskTitleInput.value = task.titre;
      taskDescInput.value = task.description || '';
      taskModuleSelect.value = task.module || 'audit';

      document.getElementById('modal-title').textContent = 'Modifier la tâche';
      document.getElementById('taskModal').classList.remove('hidden');
    } else {
      alert("Erreur lors de la récupération des tâches");
    }
  } catch (e) {
    console.error(e);
    alert("Erreur réseau");
  }
}

// Gère l'ajout ou la modification via le formulaire
async function handleTaskSubmit(e) {
  e.preventDefault();
  const id = taskIdInput.value.trim();
  const titre = taskTitleInput.value.trim();
  const description = taskDescInput.value.trim();
  const module = taskModuleSelect.value;

  if (!titre) {
    alert('Le titre est obligatoire');
    return;
  }

  const taskData = { titre, description, module };

  try {
    let url = `${API_BASE}?action=add`;
    let method = 'POST';

    if (id) {
      url = `${API_BASE}?action=update&id=${id}`;
      method = 'PUT';
    }

    const res = await fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(taskData)
    });
    const data = await res.json();
    if (data.success) {
      taskForm.reset();
      taskIdInput.value = ''; // Clear ID after save
      document.getElementById('taskModal').classList.add('hidden');
      loadTasks();
    } else {
      alert('Erreur lors de la sauvegarde');
    }
  } catch (e) {
    console.error(e);
    alert('Erreur réseau');
  }
}

// Toggle statut "terminée"
async function toggleTask(id, checked) {
  if (!checked) return; // Ne réagit que quand on coche

  try {
    const res = await fetch(`${API_BASE}?action=update&id=${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ statut: 'terminee' })
    });
    const data = await res.json();
    if (data.success) {
      loadTasks();
    } else {
      alert('Erreur lors de la mise à jour du statut');
    }
  } catch (e) {
    console.error(e);
  }
}

// Supprimer une tâche
async function deleteTask(id) {
  if (!confirm('Supprimer cette tâche ?')) return;

  try {
    const res = await fetch(`${API_BASE}?action=delete&id=${id}`, { method: 'DELETE' });
    const data = await res.json();
    if (data.success) {
      loadTasks();
    } else {
      alert('Erreur lors de la suppression');
    }
  } catch (e) {
    console.error(e);
  }
}

// Marquer toutes les tâches comme faites et supprimer
async function handleMarkAllDone() {
  if (!confirm('Tout marquer comme fait et supprimer ?')) return;
  try {
    const res = await fetch(`${API_BASE}?action=complete_all`, { method: 'POST' });
    const data = await res.json();
    if (data.success) loadTasks();
    else alert('Erreur : Impossible de terminer toutes les tâches');
  } catch (e) {
    console.error(e);
  }
}

// Vider toute la liste
async function handleClearAll() {
  if (!confirm('Vider toute la liste ?')) return;
  try {
    const res = await fetch(`${API_BASE}?action=clear_all`, { method: 'DELETE' });
    const data = await res.json();
    if (data.success) loadTasks();
    else alert('Erreur lors du vidage');
  } catch (e) {
    console.error(e);
  }
}

// Met à jour les stats visibles
function updateStats(tasks) {
  const total = tasks.length;
  const completed = tasks.filter(t => t.statut === 'terminee').length;
  const pending = total - completed;
  const progress = total ? Math.round((completed / total) * 100) : 0;

  document.getElementById('total-tasks').textContent = total;
  document.getElementById('completed-tasks').textContent = completed;
  document.getElementById('pending-tasks').textContent = pending;
  document.getElementById('progress-percent').textContent = progress + '%';
}
