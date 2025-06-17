const tableBody = document.getElementById('candidatesTableBody');
const form = document.getElementById('addCandidateForm');

// Afficher les candidats
async function fetchCandidates() {
  const res = await fetch('../php/get-candidats.php');
  const data = await res.json();
  return data;
}

async function renderTable() {
  const candidats = await fetchCandidates();
  tableBody.innerHTML = '';

  if (candidats.length === 0) {
    tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Aucun candidat trouvé</td></tr>';
    return;
  }

  candidats.forEach(c => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${c.nom}</td>
      <td>${c.poste}</td>
      <td>${c.telephone}</td>
      <td><a href="${c.cv}" target="_blank">Voir CV</a></td>
      <td>${c.statut}</td>
      <td>${c.entretien ?? ''}</td>
    `;
    tableBody.appendChild(tr);
  });
}

// Gestion du modal
document.getElementById('openFormBtn').onclick = () => {
  document.getElementById('modal').classList.remove('hidden');
};

document.getElementById('cancelBtn').onclick = () => {
  document.getElementById('modal').classList.add('hidden');
  form.reset();
};

document.getElementById('modal').onclick = (e) => {
  if (e.target === document.getElementById('modal')) {
    document.getElementById('modal').classList.add('hidden');
    form.reset();
  }
};

// Soumission formulaire
form.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = {
    nom: form.nom.value,
    poste: form.poste.value,
    telephone: form.telephone.value,
    cv: form.cv.value,
    statut: form.statut.value,
    entretien: form.entretien.value || null
  };

  const res = await fetch('../php/ajouter-candidat.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(formData)
  });

  const result = await res.json();
  if (result.success) {
    document.getElementById('modal').classList.add('hidden');
    form.reset();
    renderTable();
  } else {
    alert("Erreur : " + result.message);
  }
});

renderTable(); // chargement initial
