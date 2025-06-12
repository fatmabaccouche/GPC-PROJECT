const tasks = [
  "Valider les feedbacks des stagiaires",
  "Préparer les documents pour les entretiens RH",
  "Vérifier les absences dans le planning",
  "Envoyer le rappel de formation sécurité",
  "Archiver les anciennes candidatures"
];

const taskList = document.getElementById("task-list");

// Affichage initial des tâches
tasks.forEach((text, i) => {
  createTaskElement(text, i);
});

// Fonction pour créer une tâche
function createTaskElement(text, index = 0) {
  const li = document.createElement("li");
  li.className = "task";
  li.style.animationDelay = `${index * 0.15}s`;

  const checkbox = document.createElement("input");
  checkbox.type = "checkbox";
  checkbox.setAttribute("aria-label", `Marquer la tâche '${text}' comme terminée`);
  checkbox.addEventListener("change", () => {
    li.classList.toggle("completed", checkbox.checked);
  });

  const span = document.createElement("span");
  span.textContent = text;

  li.appendChild(checkbox);
  li.appendChild(span);
  taskList.appendChild(li);
}

// Ajouter une tâche
document.getElementById("addTaskBtn").addEventListener("click", () => {
  const taskText = prompt("Entrez une nouvelle tâche :");
  if (taskText && taskText.trim()) {
    createTaskElement(taskText.trim());
  }
});

// Tout marquer comme fait
document.getElementById("markAllDoneBtn").addEventListener("click", () => {
  const tasks = document.querySelectorAll("#task-list .task");
  tasks.forEach(task => {
    const checkbox = task.querySelector("input[type='checkbox']");
    checkbox.checked = true;
    task.classList.add("completed");
  });
});
