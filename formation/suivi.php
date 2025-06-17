<?php
// === BACKEND PHP ===
$host = "localhost";
$dbname = "rhgpc";
$username = "root";
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $action = $_POST['action'];

    if ($action === "ajouter") {
      $filename = "default.png"; // Image par défaut
      
      if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $filename = uniqid() . "_" . basename($_FILES['photo']['name']);
        $filePath = $uploadDir . $filename;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $filePath)) {
          echo "Erreur lors de l'upload de la photo.";
          exit;
        }
      }
      
      $stmt = $pdo->prepare("INSERT INTO stagiaires (photo, nom, prenom, email, telephone, departement, encadrant, `date-debut`, `date-fin`, annee)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->execute([
        $filename,
        $_POST["nom"],
        $_POST["prenom"],
        $_POST["email"],
        $_POST["telephone"],
        $_POST["departement"],
        $_POST["encadrant"],
        $_POST["date_debut"],
        $_POST["date_fin"],
        $_POST["annee"]
      ]);
      echo "Stagiaire ajouté avec succès.";
      exit;
    }

    if ($action === "lister") {
      $stmt = $pdo->query("SELECT * FROM stagiaires ORDER BY id DESC");
      echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
      exit;
    }

  } catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage();
    exit;
  }
}
?>

<!-- === FRONTEND HTML === -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Suivi des Stagiaires</title>
  <link rel="stylesheet" href="../css/sidebar.css" />
  <link rel="stylesheet" href="../css/suivi.css" />
</head>
<body style="display: flex;">

  <!-- Sidebar -->
  <div class="sidebar">
    <div id="sidebarContainer"></div>
  </div>

  <!-- Contenu principal -->
  <div class="main">
    <!-- Header -->
    <div id="headerContainer"></div>

    <h1>Suivi des Stagiaires</h1>

    <!-- Formulaire d'ajout -->
    <form id="addInternForm" class="form-container" enctype="multipart/form-data">
      <input type="file" id="photo" name="photo" />
      <input type="text" id="nom" name="nom" placeholder="Nom" required />
      <input type="text" id="prenom" name="prenom" placeholder="Prénom" required />
      <input type="email" id="email" name="email" placeholder="Email" required />
      <input type="tel" id="telephone" name="telephone" placeholder="Téléphone" required />
      <input type="text" id="departement" name="departement" placeholder="Département" required />
      <input type="text" id="encadrant" name="encadrant" placeholder="Encadrant" required />
      <input type="date" id="date_debut" name="date_debut" required />
      <input type="date" id="date_fin" name="date_fin" required />
      <input type="number" id="annee" name="annee" placeholder="Année" required />
      <button type="submit">Ajouter</button>
    </form>

    <!-- Recherche -->
    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Rechercher un stagiaire..." />
    </div>

    <!-- Tableau -->
    <table>
      <thead>
        <tr>
          <th>Photo</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Département</th>
          <th>Encadrant</th>
          <th>Date début</th>
          <th>Date fin</th>
          <th>Année</th>
        </tr>
      </thead>
      <tbody id="listeStagiaires"></tbody>
    </table>
  </div>

  <!-- Script JS intégré -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const form = document.getElementById("addInternForm");
      const liste = document.getElementById("listeStagiaires");

      // Soumission du formulaire
      form.addEventListener("submit", (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        formData.append("action", "ajouter");

        fetch("../formation/suivi.php", {
          method: "POST",
          body: formData,
        })
        .then(res => res.text())
        .then(data => {
          alert(data);
          form.reset();
          afficherStagiaires();
        })
        .catch(err => console.error("Erreur AJAX:", err));
      });

      // Affichage des stagiaires
      function afficherStagiaires() {
        const data = new FormData();
        data.append("action", "lister");

        fetch("../formation/suivi.php", {
          method: "POST",
          body: data,
        })
        .then(res => res.json())
        .then(stagiaires => {
          liste.innerHTML = "";
          stagiaires.forEach(s => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
              <td><img src="../uploads/${s.photo}" width="40" /></td>
              <td>${s.nom}</td>
              <td>${s.prenom}</td>
              <td>${s.email}</td>
              <td>${s.telephone}</td>
              <td>${s.departement}</td>
              <td>${s.encadrant}</td>
              <td>${s["date-debut"]}</td>
              <td>${s["date-fin"]}</td>
              <td>${s.annee}</td>
            `;
            liste.appendChild(tr);
          });
        });
      }

      afficherStagiaires(); // Initialisation
    });
  </script>

  <!-- Chargement dynamique header/sidebar -->
  <script>
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => document.getElementById("headerContainer").innerHTML = html);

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
