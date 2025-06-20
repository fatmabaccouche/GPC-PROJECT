document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById("addModal");
  const openModalBtn = document.getElementById("openModalBtn");
  const closeModalBtn = document.querySelector(".close");
  const addCandidateForm = document.getElementById("addCandidateForm");
  const candidatesTableBody = document.getElementById("candidatesTableBody");

  openModalBtn.onclick = () => modal.style.display = "block";
  closeModalBtn.onclick = () => modal.style.display = "none";
  window.onclick = (event) => {
    if (event.target == modal) modal.style.display = "none";
  };

  // Charger les candidats existants
  function loadCandidates() {
    fetch('../php/get-candidats.php')
      .then(res => res.json())
      .then(data => {
        candidatesTableBody.innerHTML = '';
        data.forEach(c => {
          const row = `
          <tr>
            <td>${c.nom}</td>
            <td>${c.poste}</td>
            <td>${c.telephone}</td>
            <td><a href="${c.cv}" target="_blank" class="btn-primary view-cv">Voir CV</a></td>
            <td class="status-column">
              <select class="status-select" data-id="${c.id}">
                <option value="En attente" ${c.statut === 'En attente' ? 'selected' : ''}>En attente</option>
                <option value="Accepté" ${c.statut === 'Accepté' ? 'selected' : ''}>Accepté</option>
                <option value="Refusé" ${c.statut === 'Refusé' ? 'selected' : ''}>Refusé</option>
              </select>
            </td>
            <td>${c.date_candidature || '-'}</td>
            <td>${c.date_entree || '-'}</td>
            <td class="actions-column">
              <button class="delete-btn" data-id="${c.id}">Supprimer</button>
            </td>
          </tr>
          `;

          candidatesTableBody.innerHTML += row;
        });
        
        // Ajouter les écouteurs d'événements pour les boutons de suppression
        document.querySelectorAll('.delete-btn').forEach(btn => {
          btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (confirm('Êtes-vous sûr de vouloir supprimer ce candidat ?')) {
              deleteCandidate(id);
            }
          });
        });
        
        // Ajouter les écouteurs d'événements pour les changements de statut
        document.querySelectorAll('.status-select').forEach(select => {
          select.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const newStatus = this.value;
            updateCandidateStatus(id, newStatus);
          });
        });
      });
  }

  loadCandidates();

  // Envoi du formulaire
  addCandidateForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const formData = new FormData(addCandidateForm);

    fetch("../php/ajouter-candidat.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert("Candidat ajouté !");
          modal.style.display = "none";
          addCandidateForm.reset();
          loadCandidates();
        } else {
          alert("Erreur : " + data.message);
        }
      })
      .catch(err => {
        console.error("Erreur :", err);
        alert("Erreur de connexion.");
      });
  });

  // Fonction pour mettre à jour le statut d'un candidat
  function updateCandidateStatus(id, status) {
    fetch('../php/update_candidat_status.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `id=${id}&status=${status}`
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        console.log('Statut mis à jour avec succès');
      } else {
        alert('Erreur lors de la mise à jour du statut: ' + data.message);
      }
    })
    .catch(err => {
      console.error('Erreur:', err);
      alert('Erreur de connexion lors de la mise à jour du statut.');
    });
  }

  // Fonction pour supprimer un candidat
  function deleteCandidate(id) {
    fetch(`../php/delete_candidat.php?id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Candidat supprimé avec succès');
          loadCandidates();
        } else {
          alert('Erreur lors de la suppression: ' + data.message);
        }
      })
      .catch(err => {
        console.error('Erreur:', err);
        alert('Erreur de connexion lors de la suppression.');
      });
  }

});
