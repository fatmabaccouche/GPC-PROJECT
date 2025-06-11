document.getElementById('ajouterBtn').addEventListener('click', function () {
  const nom = document.getElementById('nom').value.trim();
  const poste = document.getElementById('poste').value.trim();
  const email = document.getElementById('email').value.trim();
  const telephone = document.getElementById('telephone').value.trim();
  const departement = document.getElementById('departement').value.trim();
  const encadrant = document.getElementById('encadrant').value.trim();

  if (!nom || !poste || !email || !telephone || !departement || !encadrant) {
    alert("Veuillez remplir tous les champs.");
    return;
  }

  const tableau = document.getElementById('listeStagiaires');

  const ligne = document.createElement('tr');

  ligne.innerHTML = `
    <td>${nom}</td>
    <td>${poste}</td>
    <td><a href="mailto:${email}">${email}</a></td>
    <td>${telephone}</td>
    <td>${departement}</td>
    <td>${encadrant}</td>
    <td>
      <select>
        <option>En cours</option>
        <option>Terminé</option>
        <option>Interrompu</option>
      </select>
    </td>
    <td><button class="btn-supprimer">Supprimer</button></td>
  `;

  tableau.appendChild(ligne);

  // Réinitialiser les champs
  document.getElementById('nom').value = '';
  document.getElementById('poste').value = '';
  document.getElementById('email').value = '';
  document.getElementById('telephone').value = '';
  document.getElementById('departement').value = '';
  document.getElementById('encadrant').value = '';

  // Bouton de suppression
  ligne.querySelector('.btn-supprimer').addEventListener('click', () => {
    ligne.remove();
  });
});

// Fonction de recherche
document.getElementById('recherche').addEventListener('input', function () {
  const filtre = this.value.toLowerCase();
  const lignes = document.querySelectorAll('#listeStagiaires tr');

  lignes.forEach(ligne => {
    const texte = ligne.textContent.toLowerCase();
    ligne.style.display = texte.includes(filtre) ? '' : 'none';
  });
});
