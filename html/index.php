<?php
require_once '../php/db.php'; // ajuste le chemin selon l'emplacement réel

try {
    // Nombre total employés
    $stmtEmp = $pdo->query("SELECT COUNT(*) FROM employees");
    $totalEmployes = $stmtEmp->fetchColumn();

    // Nombre total stagiaires
    $stmtStag = $pdo->query("SELECT COUNT(*) FROM stagiaires");
    $totalStagiaires = $stmtStag->fetchColumn();

    // Nombre nouveaux recrutements (exemple : recrutement cette année)
    $stmtRec = $pdo->query("SELECT COUNT(*) FROM candidatures");
    $totalRecrutements = $stmtRec->fetchColumn();

} catch (PDOException $e) {
    $totalEmployes = 0;
    $totalStagiaires = 0;
    $totalRecrutements = 0;
}
?>



<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil RH - GPC</title>
<<<<<<< HEAD
  <link rel="stylesheet" href="../css/acceuil.css?v=<?= time() ?>" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <style>
    /* Force la nouvelle couleur des cartes info */
    .info-card {
      background: linear-gradient(135deg, #244e92, #173d8e) !important;
      box-shadow: 0 5px 15px rgba(36, 78, 146, 0.3) !important;
    }
    .info-card:hover {
      background: linear-gradient(135deg, #173d8e, #244e92) !important;
      box-shadow: 0 8px 20px rgba(36, 78, 146, 0.4) !important;
    }
  </style>
=======
  <link rel="stylesheet" href="../css/responsive-base.css" />
  <link rel="stylesheet" href="../css/acceuil.css" />
  <link rel="stylesheet" href="../css/sidebar.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
>>>>>>> 794efb29914f7b8ce458a4839d4b21c71b943693
</head>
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
      <div class="card" id="auditCard" style="cursor:pointer;" onclick="window.location.href='../acceuil/audit.php';">
        <img src="https://cdn-icons-png.flaticon.com/128/4308/4308079.png" alt="Audit & Conformité" />
        <h3>Audit & Conformité RH</h3>
        <p>Suivi des documents, normes internes et obligations légales.</p>
      </div>
      <div class="card" id="documentsCard" style="cursor:pointer;" onclick="window.location.href='../acceuil/documents.php'">
        <img src="https://cdn-icons-png.flaticon.com/128/5442/5442020.png" alt="Documents & Procédures RH" />
        <h3>Documents & Procédures RH</h3>
        <p>Accès rapide aux documents et procédures internes.</p>
      </div>

      <div class="card" id="prioritesCard" style="cursor:pointer;" onclick="window.location.href='priorite.php';">
        <img src="https://cdn-icons-png.flaticon.com/128/4014/4014663.png" alt="Priorités RH" />
        <h3>Priorités du jour</h3>
        <p>Tâches urgentes et suivi quotidien</p>
      </div>
      <div class="card" id="objectifCard" style="cursor:pointer;">
        <img src="https://cdn-icons-png.flaticon.com/128/3135/3135715.png" alt="Culture et valeurs">

        <h3>Culture et Valeurs</h3>
        <p>Valeurs d'entreprise et culture organisationnelle</p>
      </div>


  <!-- Tendances RH -->

      <div class="card" id="tendancesCard" style="cursor: pointer;">
        <img src="https://cdn-icons-png.flaticon.com/128/7966/7966941.png" alt="">
        <h3>Tendance RH</h3>
        <p>Dernières tendances et innovations dans le domaine des ressources humaines</p>
      </div>


    </section>
    </div>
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
  <script>
    // Gestion de la sidebar mobile
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if (menuBtn && sidebar && overlay) {
      menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
      });

      overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
      });
    }
  </script>
  <script>
    // Test de connectivité pour priorite.php
    fetch('priorite.php', { method: 'HEAD' })
      .then(response => {
        if (response.ok) {
          console.log('✅ priorite.php est accessible');
        } else {
          console.warn('⚠️ priorite.php retourne une erreur:', response.status);
        }
      })
      .catch(error => {
        console.error('❌ Erreur d\'accès à priorite.php:', error);
      });
  </script>
</body>
</html>
