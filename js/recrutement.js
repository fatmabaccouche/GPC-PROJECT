document.addEventListener('DOMContentLoaded', () => {
  const tableBody = document.getElementById('candidatesTableBody');
  const form = document.getElementById('addCandidateForm');
  const searchInput = document.getElementById('searchInput');
  let candidates = [];

  // Charger tous les candidats
  function loadCandidates() {
    fetch('../php/recrutement_api.php?action=list')
      .then(res => res.json())
      .then(data => {
        candidates = data;
        renderTable(candidates);
      });
  }

  // Affichage du tableau
  function renderTable(data) {
    tableBody.innerHTML = '';
    if (data.length === 0) {
      const tr = document.createElement('tr');
      tr.innerHTML = `<td colspan="7" style="text-align:center; color:#999; padding:20px;">Aucun candidat trouvé.</td>`;
      tableBody.appendChild(tr);
      return;
    }

    data.forEach(candidate => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${candidate.nom}</td>
        <td>${candidate.poste}</td>
        <td><a href="mailto:${candidate.email || ''}">${candidate.email || ''}</a></td>
        <td>${candidate.telephone}</td>
        <td><button class="action-btn view-cv">Voir CV</button></td>
        <td>
          <select class="status-select">
            <option value="En attente" ${candidate.statut === "En attente" ? "selected" : ""}>En attente</option>
            <option value="Accepté" ${candidate.statut === "Accepté" ? "selected" : ""}>Accepté</option>
            <option value="Refusé" ${candidate.statut === "Refusé" ? "selected" : ""}>Refusé</option>
          </select>
        </td>
        <td>
          <button class="action-btn delete-btn">Supprimer</button>
        </td>
      `;

      // Voir le CV
      tr.querySelector('.view-cv').addEventListener('click', () => {
        window.open(candidate.cv, '_blank');
      });

      // Modifier statut
      tr.querySelector('.status-select').addEventListener('change', (e) => {
        const newStatut = e.target.value;
        fetch('../php/recrutement_api.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'updateStatut', id: candidate.id, statut: newStatut })
        });
      });

      // Supprimer candidat
      tr.querySelector('.delete-btn').addEventListener('click', () => {
        if (confirm(`Supprimer la candidature de ${candidate.nom} ?`)) {
          fetch('../php/recrutement_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', id: candidate.id })
          })
          .then(res => res.json())
          .then(result => {
            if (result.success) loadCandidates();
          });
        }
      });

      tableBody.appendChild(tr);
    });
  }

  // Soumission du formulaire
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    data.action = 'add';

    fetch('../php/recrutement_api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
      if (result.success) {
        form.reset();
        loadCandidates();
      }
    });
  });
    // Modal
  const modal = document.getElementById('addModal');
  const openModalBtn = document.getElementById('openModalBtn');
  const closeModalBtn = document.querySelector('.close');

  openModalBtn.addEventListener('click', () => {
    modal.style.display = 'block';
  });

  closeModalBtn.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });

  // Après ajout, fermer la modale
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    data.action = 'add';

    fetch('../php/recrutement_api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
      if (result.success) {
        form.reset();
        modal.style.display = 'none';
        loadCandidates();
      }
    });
  });


  // Recherche instantanée
  searchInput.addEventListener('input', () => {
    const q = searchInput.value.toLowerCase();
    const filtered = candidates.filter(c =>
      c.nom.toLowerCase().includes(q) ||
      c.poste.toLowerCase().includes(q) ||
      c.telephone.toLowerCase().includes(q) ||
      c.cv.toLowerCase().includes(q) ||
      c.statut.toLowerCase().includes(q)
    );
    renderTable(filtered);
  });

  // Initialisation
  loadCandidates();
});
