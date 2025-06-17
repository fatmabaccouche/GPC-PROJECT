<?php
// Connexion à la base de données
$host = "localhost";
$dbname = "rhgpc"; // nom de ta base
$username = "root"; // adapte selon ta config
$password = "";     // adapte selon ta config

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Nombre total employés
    $stmtEmp = $pdo->query("SELECT COUNT(*) FROM employees");
    $totalEmployes = $stmtEmp->fetchColumn();

    // Nombre total stagiaires
    $stmtStag = $pdo->query("SELECT COUNT(*) FROM stagiaires");
    $totalStagiaires = $stmtStag->fetchColumn();

    // Nombre nouveaux recrutements (exemple : recrutement cette année)
    $stmtRec = $pdo->query("SELECT COUNT(*) FROM employees WHERE YEAR(date) = YEAR(CURDATE())");
    $totalRecrutements = $stmtRec->fetchColumn();

} catch (PDOException $e) {
    // En cas d'erreur, valeurs par défaut
    $totalEmployes = 0;
    $totalStagiaires = 0;
    $totalRecrutements = 0;
    // Optionnel : log ou afficher erreur en mode dev
}
?>


<!DOCTYPE html>
<html>

<head>
  <title>Accueil RH - GPC</title>
  <link rel="stylesheet" href="../css/acceuil.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
</h <link rel="stylesheet" href="../css/sidebar.css" />ead>

<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <!-- Informations RH -->
   
    <section class="info-panel">
    <div class="info-card">
      <h2>+<?php echo $totalEmployes; ?></h2>
      <p>Employés</p>
    </div>
    <div class="info-card">
      <h2>+<?php echo $totalStagiaires; ?></h2>
      <p>Stagiaires</p>
    </div>
    <div class="info-card">
      <h2>+<?php echo $totalRecrutements; ?></h2>
      <p>Nouveaux recrutements</p>
    </div>
  </section>


    <!-- Cartes RH -->
    <section class="cards">
      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/128/5427/5427105.png" alt="Dashboard" />
        <h3>Audit & Conformité RH</h3>
        <p>Suivi des documents, normes internes et obligations légales.</p>
      </div>
      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/128/5788/5788570.png" alt="Chiffres RH" />
        <h3>Documents & Procédures RH</h3>
        <p>Accès rapide aux documents et procédures internes RH</p>
      </div>

      <div class="card" id="prioritesCard" style="cursor:pointer;">

        <img src="https://cdn-icons-png.flaticon.com/128/13132/13132480.png" alt="Priorités RH" />
        <h3>Priorités du jour</h3>
        <p>Tâches urgentes et suivi quotidien</p>
      </div>
      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/128/566/566958.png" alt="">

        <h3>Objectifs de la Semaine</h3>
        <p>Suivi stratégique des priorités hebdomadaires</p>
      </div>


  <!-- Événements à Venir & Activités Récentes -->

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/128/8772/8772221.png" alt="">
        <h3>Événements à Venir</h3>
        <p>Agenda prévisionnel des événements RH à ne pas manquer</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/128/5738/5738543.png" alt="">
      <div class="card" id="ActiviteCard" style="cursor:pointer;">
        <img src="https://cdn-icons-png.flaticon.com/128/6754/6754579.png" alt="">

        <h3>Activités Récentes</h3>
        <p>Récapitulatif des dernières actions RH et initiatives internes.</p>
      </div>
    </section>

  </main>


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



  <script src="../js/acceuil.js"></script>
  <script src="../js/sidebar.js"></script>
</body>
</html>
