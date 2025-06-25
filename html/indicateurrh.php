<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Indicateurs RH - Tableau de bord</title>
  <link rel="stylesheet" href="../css/sidebar.css">
  <link rel="stylesheet" href="../css/indicateurrh.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div id="sidebarContainer"></div>
  </div>

  <!-- Contenu principal -->
  <main class="main-content">
    <header id="headerContainer"></header>

    <div class="app-container">
      <header class="app-header">
        <h1>Indicateurs RH</h1>
        <div class="actions">
          <p>Suivez l'évolution des indicateurs clés RH</p>
        </div>
      </header>

    <div class="charts-grid">
      <!-- Taux de Turnover -->
      <div class="chart-card" id="turnoverChartContainer">
        <h3>Taux de Turnover</h3>
        <canvas id="turnoverChart"></canvas>
      </div>

      <!-- Délai moyen de recrutement -->
      <div class="chart-card">
        <h3>Délai Moyen de Recrutement</h3>
        <canvas id="recruitmentDelayChart"></canvas>
      </div>

      <!-- Nombre de Stagiaires -->
      <div class="chart-card">
        <h3>Nombre de Stagiaires par Mois</h3>
        <canvas id="internsChart"></canvas>
      </div>
    </div>
    <div class="toolbar">
      <label for="yearSelect">Année :</label>
      <select id="yearSelect">
        <option value="2025" selected>2025</option>
        <option value="2024">2024</option>
        <option value="2023">2023</option>
        <option value="2022">2022</option>
        <option value="2021">2021</option>
        <option value="2020">2020</option>
      </select>

      <button id="exportPdfBtn">Exporter en PDF</button>
    </div>
    </div>
  </main>

  <!-- Chargement dynamique de la sidebar et header -->
  <script>
    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => document.getElementById("sidebarContainer").innerHTML = html);

    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => document.getElementById("headerContainer").innerHTML = html);
  </script>
  
  <script src="../js/sidebar.js"></script>
  <script src="../js/indicateurrh.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>


</body>
</html>
