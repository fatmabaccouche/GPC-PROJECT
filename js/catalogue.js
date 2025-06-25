function ajouterOuModifierFormation() {
  const id = document.getElementById('formationId').value;
  const titre = document.getElementById('titre').value;
  const formateur = document.getElementById('formateur').value;
  const dateDebut = document.getElementById('dateDebut').value;
  const dateFin = document.getElementById('dateFin').value;
  const description = document.getElementById('description').value;
  const statut = document.getElementById('statut').value;

  if (!titre || !formateur || !dateDebut || !dateFin) {
    alert("Veuillez remplir tous les champs requis.");
    return;
  }

  fetch('../php/catalogue_api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      action: id ? 'update' : 'add',
      id,
      titre,
      formateur,
      dateDebut,
      dateFin,
      description,
      statut
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      location.reload();
    } else {
      alert("Erreur : " + data.message);
    }
  });
}

function modifierFormation(id) {
  fetch(`../php/catalogue_api.php?action=get&id=${id}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const f = data.formation;
        document.getElementById('formationId').value = f.id;
        document.getElementById('titre').value = f.titre;
        document.getElementById('formateur').value = f.formateur;
        document.getElementById('dateDebut').value = f.date_debut;
        document.getElementById('dateFin').value = f.date_fin;
        document.getElementById('description').value = f.description;
        document.getElementById('statut').value = f.statut;

        // Ouvrir la modal de modification
        document.getElementById("modalFormation").style.display = "block";
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        alert("Erreur lors de la récupération des données.");
      }
    });
}


function supprimerFormation(id) {
  if (confirm("Supprimer cette formation ?")) {
    fetch('../php/catalogue_api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'delete', id })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert("Erreur : " + data.message);
      }
    });
  }
}

function rechercherFormation() {
  const terme = document.getElementById("recherche").value.toLowerCase();
  const lignes = document.querySelectorAll("#catalogueBody tr");
  lignes.forEach(tr => {
    const txt = tr.textContent.toLowerCase();
    tr.style.display = txt.includes(terme) ? "" : "none";
  });
}

document.querySelectorAll(".select-statut").forEach(select => {
  select.addEventListener("change", e => {
    const tr = e.target.closest("tr");
    const id = tr.getAttribute("data-id");
    const newStatut = e.target.value;

    fetch('../php/catalogue_api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'updateStatut', id, statut: newStatut })
    });
  });
});
document.getElementById("btnAjouterFormation").addEventListener("click", () => {
  // Réinitialise le formulaire
  document.getElementById('formationId').value = '';
  document.getElementById('titre').value = '';
  document.getElementById('formateur').value = '';
  document.getElementById('dateDebut').value = '';
  document.getElementById('dateFin').value = '';
  document.getElementById('description').value = '';
  document.getElementById('statut').value = 'Disponible';

  document.getElementById("modalFormation").style.display = "block";
});

function fermerModal() {
  document.getElementById("modalFormation").style.display = "none";
}
