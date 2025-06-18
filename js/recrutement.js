document.addEventListener('DOMContentLoaded', () => {
  const tableBody = document.getElementById('candidatesTableBody');
  const form = document.getElementById('addCandidateForm');
  const searchInput = document.getElementById('searchInput');
  let candidates = [];

  // Charger les candidats depuis la base de données
  function loadCandidates() {
    fetch('../php/get-candidats.php')
      .then(res => res.json())
      .then(data => {
        candidates = data;
        renderTable(candidates);
      });
  }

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

      // Actions
      tr.querySelector('.view-cv').addEventListener('click', () => {
        window.open(candidate.cv, '_blank');
      });

      tr.querySelector('.status-select').addEventListener('change', (e) => {
        candidate.statut = e.target.value;
        // Tu peux ajouter ici une requête AJAX pour sauvegarder le nouveau statut
      });

      tr.querySelector('.delete-btn').addEventListener('click', () => {
        if (confirm(`Supprimer la candidature de ${candidate.nom} ?`)) {
          // Tu peux créer un delete-candidat.php ici
        }
      });

      tableBody.appendChild(tr);
    });
  }

  // Soumission du formulaire
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    fetch('../php/ajouter-candidat.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(result => {
      if (result.success) {
        form.reset();
        loadCandidates();
      }
    });
  });

  // Filtrer
  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase();
    const filtered = candidates.filter(c =>
      c.nom.toLowerCase().includes(query) ||
      c.poste.toLowerCase().includes(query) ||
      c.telephone.toLowerCase().includes(query) ||
      c.cv.toLowerCase().includes(query) ||
      c.statut.toLowerCase().includes(query)
    );
    renderTable(filtered);
  });

  // Charger les données au chargement de la page
  loadCandidates();
});
