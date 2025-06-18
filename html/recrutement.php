<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Recrutement RH - Gestion des candidatures</title>
  <link rel="stylesheet" href="../css/recrutement.css">
  <link rel="stylesheet" href="../css/sidebar.css">
</head>
<body>
  <div class="sidebar">
    <!-- Ta sidebar ici -->
  </div>

  <main>
    <h1>Candidatures</h1>
    <button id="openFormBtn">Ajouter un candidat</button>

    <table>
      <thead>
        <tr>
          <th>Nom</th>
          <th>Poste</th>
          <th>Téléphone</th>
          <th>CV</th>
          <th>Statut</th>
          <th>Entretien</th>
        </tr>
      </thead>
      <tbody id="candidatesTableBody">
        <!-- Rempli dynamiquement -->
      </tbody>
    </table>
  </main>

  <!-- Modal d'ajout -->
  <div id="modal" class="modal hidden">
    <div class="modal-content">
      <h2>Ajouter un candidat</h2>
      <form id="addCandidateForm">
        <label>Nom : <input type="text" name="nom" required></label>
        <label>Poste : <input type="text" name="poste" required></label>
        <label>Téléphone : <input type="text" name="telephone" required></label>
        <label>URL CV : <input type="text" name="cv" required></label>
        <label>Statut :
          <select name="statut">
            <option value="En attente">En attente</option>
            <option value="Accepté">Accepté</option>
            <option value="Refusé">Refusé</option>
          </select>
        </label>
        <label>Date Entretien : <input type="date" name="entretien"></label>
        <button type="submit">Ajouter</button>
        <button type="button" id="cancelBtn">Annuler</button>
      </form>
    </div>
  </div>

  <script src="../js/recrutement.js"></script>
</body>
</html>
