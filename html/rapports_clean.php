<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rapports RH - GPC</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/rapports.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
  <div id="headerContainer"></div>
  <div id="sidebarContainer"></div>

  <main class="main-content">
    <div id="rapport-section" class="rapport-container">
      <h1>📊 Rapports RH</h1>

      <div class="kpis">
        <div class="kpi">Turnover : <span id="turnover">-- %</span></div>
        <div class="kpi">Moyenne d'âge : <span id="age">-- ans</span></div>
        <div class="kpi">Masse salariale : <span id="masse">-- €</span></div>
        <div class="kpi">Délai recrutement : <span id="delai">-- jours</span></div>
        <div class="kpi">Effectif moyen : <span id="effectif">--</span></div>
        <div class="kpi">Stagiaires/an : <span id="interns">--</span></div>
        <div class="kpi">Taux d'encadrement : <span id="encadrement">-- %</span></div>
      </div>

      <div class="charts">
        <canvas id="ageChart"></canvas>
        <canvas id="recruitmentChart"></canvas>
      </div>

      <button onclick="exportPDF()">📄 Exporter en PDF</button>
    </div>
  </main>

  <!-- JS -->
  <script src="../js/sidebar.js"></script>
  <script src="../js/rapports.js"></script>

  <!-- Injection Header & Sidebar -->
  <script>
    // Charger les composants
    Promise.all([
      fetch("../component/header-icons.html").then(res => res.text()),
      fetch("../component/sidebar-button.html").then(res => res.text())
    ]).then(([headerHtml, sidebarHtml]) => {
      document.getElementById("headerContainer").innerHTML = headerHtml;
      document.getElementById("sidebarContainer").innerHTML = sidebarHtml;
      console.log("Composants chargés");
    }).catch(error => {
      console.error("Erreur chargement composants:", error);
    });
  </script>

</body>
</html>
