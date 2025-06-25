<?php
// calendrier.php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Calendrier - RH GPC</title>
  <link rel="stylesheet" href="../css/sidebar.css">
  <link rel="stylesheet" href="../css/calendrier.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
</head>

<body>
  <div class="layout">
    <!-- Sidebar -->
    <div class="sidebar">
      <div id="sidebarContainer"></div>
    </div>

    <!-- Main -->
    <div class="main">
      <div id="headerContainer"></div>

      <!-- Calendrier -->
      <div class="calendar-container">
        <h1><i class="fa fa-calendar"></i> Calendrier RH</h1>
        <div id="calendar"></div>
      </div>
    </div>
  </div>

  <!-- Modal événement -->
  <div id="eventModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h3 id="modalDate"></h3>
      <textarea id="eventText" rows="4" placeholder="Écrire un événement..."></textarea>
      <div class="modal-buttons">
        <button id="saveEvent">Enregistrer</button>
        <button id="deleteEvent">Supprimer</button>
      </div>
    </div>
  </div>

  <!-- Chargement header + sidebar -->
  <script>
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => { document.getElementById("headerContainer").innerHTML = html; });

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

  <!-- Script calendrier -->
  <script src="../js/calendrier.js"></script>
  <script src="../js/sidebar.js"></script>
</body>
</html>
