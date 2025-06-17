// Sélection des éléments DOM
const openFormBtn = document.getElementById('openFormBtn');
const modal = document.getElementById('modal');
const form = document.getElementById('addCandidateForm');
const cancelBtn = document.getElementById('cancelBtn');
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('candidatesTableBody');

// Ouvrir le modal
openFormBtn.addEventListener('click', function() {
  modal.classList.remove('hidden');
});

// Fermer le modal
cancelBtn.addEventListener('click', function() {
  modal.classList.add('hidden');
  form.reset();
});

// Charger les candidats
function loadCandidates() {
  fetch('../php/get-candidats.php')
    .then(response => response.json())
    .then(data => {
      renderCandidates(data);
    })
    .catch(error => {
      console.error('Erreur:', error);
    });
}

// Afficher les candidats dans le tableau
function renderCandidates(candidates) {
  tableBody.innerHTML = '';
  
  candidates.forEach(candidate => {
    const tr = createCandidateRow(candidate);
    tableBody.appendChild(tr);
  });
}

// Créer une ligne pour un candidat
function createCandidateRow(candidate) {
  const tr = document.createElement('tr');
  
  tr.innerHTML = `
    <td>${candidate.nom}</td>
    <td>${candidate.poste}</td>
    <td>${candidate.email}</td>
    <td>${candidate.telephone}</td>
    <td><a href="${candidate.cv_url}" target="_blank" class="view-cv">Voir CV</a></td>
    <td>
      <select class="status-select">
        <option value="En attente" ${candidate.statut === 'En attente' ? 'selected' : ''}>En attente</option>
        <option value="Entretien" ${candidate.statut === 'Entretien' ? 'selected' : ''}>Entretien</option>
        <option value="Accepté" ${candidate.statut === 'Accepté' ? 'selected' : ''}>Accepté</option>
        <option value="Refusé" ${candidate.statut === 'Refusé' ? 'selected' : ''}>Refusé</option>
      </select>
    </td>
    <td>
      <button class="delete-btn">Supprimer</button>
    </td>
  `;

  // Voir CV
  tr.querySelector('.view-cv').addEventListener('click', () => {
    window.open(candidate.cv_url, '_blank');
  });

  // Changement de statut
  tr.querySelector('.status-select').addEventListener('change', e => {
    const newStatus = e.target.value;
    fetch('../php/update-statut.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: candidate.id, statut: newStatus })
    });
  });

  // Supprimer
  tr.querySelector('.delete-btn').addEventListener('click', () => {
    if (confirm(`Supprimer la candidature de ${candidate.nom} ?`)) {
      fetch('../php/delete-candidat.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: candidate.id })
      }).then(() => loadCandidates());
    }
  });

  return tr;
}

// Soumission du formulaire
form.addEventListener('submit', e => {
  e.preventDefault();
  const formData = {
    nom: form.name.value,
    poste: form.position.value,
    email: form.email.value,
    telephone: form.phone.value,
    cv_url: form.cvUrl.value
  };

  fetch('../php/add-candidat.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(formData)
  }).then(() => {
    form.reset();
    modal.classList.add('hidden');
    loadCandidates();
  });
});

// Recherche
searchInput.addEventListener('input', function() {
  const searchTerm = this.value.toLowerCase();
  
  fetch('../php/get-candidats.php')
    .then(response => response.json())
    .then(data => {
      const filteredCandidates = data.filter(candidate => 
        candidate.nom.toLowerCase().includes(searchTerm) ||
        candidate.poste.toLowerCase().includes(searchTerm) ||
        candidate.email.toLowerCase().includes(searchTerm)
      );
      renderCandidates(filteredCandidates);
    });
});

// Initialisation
loadCandidates();
