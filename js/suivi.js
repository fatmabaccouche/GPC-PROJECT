let stagiaires = JSON.parse(localStorage.getItem('stagiaires')) || [];
const form = document.getElementById('addInternForm');
const tbody = document.getElementById('listeStagiaires');
const searchInput = document.getElementById('searchInput');
let indexEdition = null;

function afficherStagiaires(data = stagiaires) {
  tbody.innerHTML = "";

  data.forEach((stagiaire, index) => {
    const tr = document.createElement('tr');

    tr.innerHTML = `
      <td>${stagiaire.nom}</td>
      <td>${stagiaire.poste}</td>
      <td>${stagiaire.email}</td>
      <td>${stagiaire.telephone}</td>
      <td>${stagiaire.departement}</td>
      <td>${stagiaire.encadrant}</td>
      <td>
        <select data-index="${index}" class="statut-select">
          <option value="En cours" ${stagiaire.statut === "En cours" ? "selected" : ""}>En cours</option>
          <option value="Terminé" ${stagiaire.statut === "Terminé" ? "selected" : ""}>Terminé</option>
          <option value="Interrompu" ${stagiaire.statut === "Interrompu" ? "selected" : ""}>Interrompu</option>
        </select>
      </td>
      <td>
        <select data-index="${index}" class="action-select">
          <option value="">Actions</option>
          <option value="modifier">Modifier</option>
          <option value="supprimer">Supprimer</option>
          <option value="detail">Afficher détail</option>
        </select>
      </td>
    `;

    tbody.appendChild(tr);
  });

  document.querySelectorAll('.statut-select').forEach(select => {
    select.addEventListener('change', e => {
      const index = e.target.dataset.index;
      stagiaires[index].statut = e.target.value;
      enregistrer();
    });
  });

  document.querySelectorAll('.action-select').forEach(select => {
    select.addEventListener('change', e => {
      const index = e.target.dataset.index;
      const action = e.target.value;

      if (action === "modifier") modifierStagiaire(index);
      else if (action === "supprimer") supprimerStagiaire(index);
      else if (action === "detail") afficherDetail(index);

      e.target.value = "";
    });
  });
}

form.addEventListener('submit', e => {
  e.preventDefault();

  const nouveau = {
    nom: form.nom.value.trim(),
    poste: form.poste.value.trim(),
    email: form.email.value.trim(),
    telephone: form.telephone.value.trim(),
    departement: form.departement.value.trim(),
    encadrant: form.encadrant.value.trim(),
    statut: "En cours"
  };

  if (indexEdition === null) {
    stagiaires.push(nouveau);
  } else {
    stagiaires[indexEdition] = nouveau;
    indexEdition = null;
  }

  enregistrer();
  form.reset();
});

searchInput.addEventListener('input', () => {
  const q = searchInput.value.toLowerCase();
  const resultats = stagiaires.filter(s =>
    Object.values(s).some(val => val.toLowerCase().includes(q))
  );
  afficherStagiaires(resultats);
});

function modifierStagiaire(index) {
  const s = stagiaires[index];
  form.nom.value = s.nom;
  form.poste.value = s.poste;
  form.email.value = s.email;
  form.telephone.value = s.telephone;
  form.departement.value = s.departement;
  form.encadrant.value = s.encadrant;
  indexEdition = index;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function supprimerStagiaire(index) {
  if (confirm("Supprimer ce stagiaire ?")) {
    stagiaires.splice(index, 1);
    enregistrer();
  }
}

function afficherDetail(index) {
  const s = stagiaires[index];
  alert(`
    Détails du stagiaire :
    Nom : ${s.nom}
    Poste : ${s.poste}
    Email : ${s.email}
    Téléphone : ${s.telephone}
    Département : ${s.departement}
    Encadrant : ${s.encadrant}
    Statut : ${s.statut}
  `);
}

function enregistrer() {
  localStorage.setItem('stagiaires', JSON.stringify(stagiaires));
  afficherStagiaires();
}

afficherStagiaires();
