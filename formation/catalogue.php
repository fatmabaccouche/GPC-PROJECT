<?php
// catalogue.php
$host = 'localhost';
$dbname = 'rhgpc';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// Récupérer les formations au chargement
$formations = $pdo->query("SELECT * FROM formations ORDER BY date_debut DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Catalogue des Formations</title>
  <link rel="stylesheet" href="formation.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 2rem;
      background-color: #f9f9f9;
    }
    h1 {
      text-align: center;
      color: #183b6b;
    }
    .form-container {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .form-container input,
    .form-container textarea,
    .form-container select {
      flex: 1;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .form-container button {
      padding: 10px 20px;
      background-color: #183b6b;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    .form-container button:hover {
      background-color: #145;
    }
    .search-box {
      margin: 1rem 0;
    }
    .search-box input {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 1rem;
      border-bottom: 1px solid #ddd;
      text-align: left;
      vertical-align: middle;
    }
    th {
      background-color: #183b6b;
      color: white;
    }
    select {
      padding: 6px 10px;
      border-radius: 6px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  
  <main class="main" style="margin-left: 15%; width: 85%;">
    <!-- Header -->
    <header id="headerContainer"></header>

  <h1>Catalogue des Formations</h1>

<button id="btnAjouterFormation" style="margin-bottom: 1rem; padding: 10px 20px; background-color: #183b6b; color: white; border: none; border-radius: 8px; cursor: pointer; float: right;">
  + Ajouter une formation
</button>


  <div class="search-box">
    <input type="text" id="recherche" placeholder="Rechercher une formation..." oninput="rechercherFormation()" />
  </div>

  <table>
    <thead>
      <tr>
        <th>Titre</th>
        <th>Formateur</th>
        <th>Période</th>
        <th>Description</th>
        <th>Statut</th>
        <th>Options</th>
      </tr>
    </thead>
    <tbody id="catalogueBody">
    <?php foreach ($formations as $f): ?>
      <tr data-id="<?= $f['id'] ?>">
        <td><?= htmlspecialchars($f['titre']) ?></td>
        <td><?= htmlspecialchars($f['formateur']) ?></td>
        <td><?= $f['date_debut'] ?> ➝ <?= $f['date_fin'] ?></td>
        <td><?= htmlspecialchars($f['description']) ?></td>
        <td>
          <select class="select-statut">
            <option value="Disponible" <?= $f['statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="Complète" <?= $f['statut'] === 'Complète' ? 'selected' : '' ?>>Complète</option>
            <option value="En cours" <?= $f['statut'] === 'En cours' ? 'selected' : '' ?>>En cours</option>
          </select>
        </td>
        <td>
          <button onclick="modifierFormation(<?= $f['id'] ?>)">Modifier</button>
          <button onclick="supprimerFormation(<?= $f['id'] ?>)">Supprimer</button>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
  </table>
  <script src="../js/catalogue.js"></script>
  <script src="../js/sidebar.js"></script>

<!-- Modal -->
<div id="modalFormation" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:999;">
  <div style="background:white; max-width:600px; margin:10% auto; padding:2rem; border-radius:10px; position:relative;">
    <span onclick="fermerModal()" style="position:absolute; top:10px; right:20px; cursor:pointer; font-size:1.2rem;">&times;</span>
    
    <h2>Ajouter / Modifier une formation</h2>
    <div class="form-container" style="flex-direction:column;">
      <input type="hidden" id="formationId" />
      <input type="text" id="titre" placeholder="Titre de la formation" />
      <input type="text" id="formateur" placeholder="Nom du formateur" />
      <input type="date" id="dateDebut" placeholder="Date de début" />
      <input type="date" id="dateFin" placeholder="Date de fin" />
      <textarea id="description" placeholder="Description courte..."></textarea>
      <select id="statut">
        <option value="Disponible">Disponible</option>
        <option value="Complète">Complète</option>
        <option value="En cours">En cours</option>
      </select>
      <button onclick="ajouterOuModifierFormation()">Valider</button>
    </div>
  </div>
</div>
 <!-- Injections dynamiques -->
  <script>
    // Injecte le header
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    // Injecte la sidebar
    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;

        const buttons = document.querySelectorAll('.sidebar button');
        buttons.forEach(btn => {
          btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
          });
        });
      });
  </script>

  
</body>
</html>
