// Tableau en mémoire des candidats
let candidates = [
  {
    id: 1,
    name: "Sophie Martin",
    position: "Développeuse Frontend",
    email: "sophie.martin@example.com",
    phone: "+33 6 12 34 56 78",
    cvUrl: "https://example.com/cvs/sophie_martin.pdf",
    status: "En attente"
  },
  {
    id: 2,
    name: "Julien Dupont",
    position: "Chef de projet",
    email: "julien.dupont@example.com",
    phone: "+33 7 98 76 54 32",
    cvUrl: "https://example.com/cvs/julien_dupont.pdf",
    status: "Accepté"
  }
];

const tableBody = document.getElementById('candidatesTableBody');
const form = document.getElementById('addCandidateForm');
const searchInput = document.getElementById('searchInput');

// Fonction pour créer une ligne du tableau
function createRow(candidate) {
  const tr = document.createElement('tr');

  tr.innerHTML = `
    <td>${candidate.name}</td>
    <td>${candidate.position}</td>
    <td><a href="mailto:${candidate.email}">${candidate.email}</a></td>
    <td>${candidate.phone}</td>
    <td><button class="action-btn view-cv" title="Voir CV">Voir CV</button></td>
    <td>
      <select class="status-select" aria-label="Changer le statut">
        <option value="En attente" ${candidate.status === "En attente" ? "selected" : ""}>En attente</option>
        <option value="Accepté" ${candidate.status === "Accepté" ? "selected" : ""}>Accepté</option>
        <option value="Refusé" ${candidate.status === "Refusé" ? "selected" : ""}>Refusé</option>
      </select>
    </td>
    <td>
      <button class="action-btn delete-btn" title="Supprimer le candidat">Supprimer</button>
    </td>
  `;

  // Bouton voir CV
  tr.querySelector('.view-cv').addEventListener('click', () => {
    window.open(candidate.cvUrl, '_blank');
  });

  // Changement statut
  tr.querySelector('.status-select').addEventListener('change', e => {
    candidate.status = e.target.value;
  });

  // Supprimer candidat
  tr.querySelector('.delete-btn').addEventListener('click', () => {
    if (confirm(`Supprimer la candidature de ${candidate.name} ?`)) {
      candidates = candidates.filter(c => c.id !== candidate.id);
      renderTable(candidates);
    }
  });

  return tr;
}

// Fonction d'affichage du tableau (avec filtre)
function renderTable(data) {
  tableBody.innerHTML = '';
  if (data.length === 0) {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td colspan="7" style="text-align:center; color:#999; padding:20px;">Aucun candidat trouvé.</td>`;
    tableBody.appendChild(tr);
    return;
  }
  data.forEach(candidate => {
    const row = createRow(candidate);
    tableBody.appendChild(row);
  });
}

// Filtre recherche
searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase();
  const filtered = candidates.filter(c =>
    c.name.toLowerCase().includes(query) ||
    c.position.toLowerCase().includes(query) ||
    c.email.toLowerCase().includes(query) ||
    c.phone.toLowerCase().includes(query) ||
    c.status.toLowerCase().includes(query)
  );
  renderTable(filtered);
});

// Ajout candidat via formulaire
form.addEventListener('submit', e => {
  e.preventDefault();

  const newCandidate = {
    id: Date.now(),
    name: form.name.value.trim(),
    position: form.position.value.trim(),
    email: form.email.value.trim(),
    phone: form.phone.value.trim(),
    cvUrl: form.cvUrl.value.trim(),
    status: "En attente"
  };

  candidates.push(newCandidate);
  renderTable(candidates);
  form.reset();
  searchInput.value = '';
});

// Affichage initial
renderTable(candidates);
// Lorsqu'un candidat est ajouté
ajouterNotification(
  "Nouvelle candidature",
  "Sami Ben Ali a postulé au poste de Développeur Front-end."
);

