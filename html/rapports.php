<?php
// rapports.php

// Tu peux ici ajouter une vérification de session si besoin
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rapports RH</title>
  <link rel="stylesheet" href="../css/sidebar.css" />
  <link rel="stylesheet" href="../css/rapports.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  <!-- Contenu principal -->
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <div class="container" id="rapport-section">
      <h1>Rapports - Indicateurs RH</h1>

      <div class="kpi-container">
        <div class="kpi">Turnover : <span id="turnover">-- %</span></div>
        <div class="kpi">Moyenne d'âge : <span id="age">-- ans</span></div>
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

  <!-- Injection Header & Sidebar APRÈS le chargement des scripts -->
  <script>
    // Charger les composants après que tout soit prêt
    Promise.all([
      fetch("../component/header-icons.html").then(res => res.text()),
      fetch("../component/sidebar-button.html").then(res => res.text())
    ]).then(([headerHtml, sidebarHtml]) => {
      document.getElementById("headerContainer").innerHTML = headerHtml;
      document.getElementById("sidebarContainer").innerHTML = sidebarHtml;

      console.log("Composants chargés, vérification turnover...");

      // Vérifier si le turnover est toujours vide après le chargement des composants
      setTimeout(() => {
        const turnoverElement = document.getElementById("turnover");
        if (turnoverElement && turnoverElement.textContent === "-- %") {
          console.log("Turnover vide après chargement composants, rechargement...");

          // Forcer le rechargement des données
          if (typeof loadTurnoverData === 'function') {
            loadTurnoverData();
          } else {
            // Fallback direct
            fetch('/gpcrh/php/get_turnover.php')
              .then(response => response.json())
              .then(data => {
                if (data.success) {
                  turnoverElement.textContent = data.turnover + " %";
                  console.log("Turnover forcé après composants:", data.turnover + "%");
                }
              })
              .catch(error => console.error("Erreur fallback:", error));
          }
        }
      }, 100);
    }).catch(error => {
      console.error("Erreur chargement composants:", error);
    });
  </script>

  <!-- Script de diagnostic en temps réel -->
  <script>
    // Diagnostic en temps réel
    console.log("=== DIAGNOSTIC TURNOVER ===");

    // Vérifier les éléments toutes les 2 secondes
    setInterval(() => {
      const turnoverElement = document.getElementById("turnover");
      const ageElement = document.getElementById("age");

      if (turnoverElement) {
        console.log("État actuel du turnover:", turnoverElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (turnoverElement.textContent === "-- %" && document.readyState === "complete") {
          console.log("Forçage du rechargement des données turnover...");

          fetch('/gpcrh/php/get_turnover.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données turnover forcées:", data);
              if (data.success) {
                turnoverElement.textContent = data.turnover + " %";
                console.log("Turnover forcé mis à jour:", data.turnover + " %");
              }
            })
            .catch(error => {
              console.error("Erreur forçage turnover:", error);
            });
        }
      } else {
        console.log("Élément turnover non trouvé");
      }

      if (ageElement) {
        console.log("État actuel de la moyenne d'âge:", ageElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (ageElement.textContent === "-- ans" && document.readyState === "complete") {
          console.log("Forçage du rechargement de la moyenne d'âge...");

          fetch('/gpcrh/php/get_average_age.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données âge forcées:", data);
              if (data.success) {
                ageElement.textContent = data.average_age + " ans";
                console.log("Moyenne d'âge forcée mise à jour:", data.average_age + " ans");
              }
            })
            .catch(error => {
              console.error("Erreur forçage âge:", error);
            });
        }
      } else {
        console.log("Élément age non trouvé");
      }

      const delaiElement = document.getElementById("delai");
      if (delaiElement) {
        console.log("État actuel du délai de recrutement:", delaiElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (delaiElement.textContent === "-- jours" && document.readyState === "complete") {
          console.log("Forçage du rechargement du délai de recrutement...");

          fetch('/gpcrh/php/get_average_recruitment_delay.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données délai forcées:", data);
              if (data.success) {
                delaiElement.textContent = data.recruitment_delay + " jours";
                console.log("Délai de recrutement forcé mis à jour:", data.recruitment_delay + " jours");
              }
            })
            .catch(error => {
              console.error("Erreur forçage délai:", error);
            });
        }
      } else {
        console.log("Élément delai non trouvé");
      }

      const effectifElement = document.getElementById("effectif");
      if (effectifElement) {
        console.log("État actuel de l'effectif moyen:", effectifElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (effectifElement.textContent === "--" && document.readyState === "complete") {
          console.log("Forçage du rechargement de l'effectif moyen...");

          fetch('/gpcrh/php/get_average_workforce.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données effectif forcées:", data);
              if (data.success) {
                effectifElement.textContent = data.average_workforce;
                console.log("Effectif moyen forcé mis à jour:", data.average_workforce);
              }
            })
            .catch(error => {
              console.error("Erreur forçage effectif:", error);
            });
        }
      } else {
        console.log("Élément effectif non trouvé");
      }

      const internsElement = document.getElementById("interns");
      if (internsElement) {
        console.log("État actuel des stagiaires par an:", internsElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (internsElement.textContent === "--" && document.readyState === "complete") {
          console.log("Forçage du rechargement des stagiaires par an...");

          const currentYear = new Date().getFullYear();
          fetch(`/gpcrh/php/get_interns_per_year.php?year=${currentYear}`)
            .then(response => response.json())
            .then(data => {
              console.log("Données stagiaires forcées:", data);
              if (data.success) {
                internsElement.textContent = data.interns_per_year;
                console.log("Stagiaires par an forcé mis à jour:", data.interns_per_year);
              }
            })
            .catch(error => {
              console.error("Erreur forçage stagiaires:", error);
            });
        }
      } else {
        console.log("Élément interns non trouvé");
      }

      const encadrementElement = document.getElementById("encadrement");
      if (encadrementElement) {
        console.log("État actuel du taux d'encadrement:", encadrementElement.textContent);

        // Si toujours vide après 5 secondes, forcer le rechargement
        if (encadrementElement.textContent === "-- %" && document.readyState === "complete") {
          console.log("Forçage du rechargement du taux d'encadrement...");

          fetch('/gpcrh/php/get_supervision_rate.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données encadrement forcées:", data);
              if (data.success) {
                encadrementElement.textContent = data.supervision_rate + " %";
                console.log("Taux d'encadrement forcé mis à jour:", data.supervision_rate + "%");
              }
            })
            .catch(error => {
              console.error("Erreur forçage encadrement:", error);
            });
        }
      } else {
        console.log("Élément encadrement non trouvé");
      }

      // Forcer le rechargement du graphique des âges si nécessaire
      if (typeof ageChart !== 'undefined' && ageChart) {
        const currentData = ageChart.data.datasets[0].data;
        const isDefaultData = JSON.stringify(currentData) === JSON.stringify([10, 30, 45, 20, 5]) ||
                              JSON.stringify(currentData) === JSON.stringify([0, 0, 0, 0, 0]);

        if (isDefaultData) {
          console.log("Graphique des âges avec données par défaut, rechargement forcé...");

          fetch('/gpcrh/php/get_age_distribution.php')
            .then(response => response.json())
            .then(data => {
              console.log("Données âges forcées:", data);
              if (data.success && ageChart) {
                const distribution = data.age_distribution;
                const newData = [
                  distribution['<25'] || 0,
                  distribution['25-30'] || 0,
                  distribution['30-40'] || 0,
                  distribution['40-50'] || 0,
                  distribution['>50'] || 0
                ];

                ageChart.data.datasets[0].data = newData;
                ageChart.update();
                console.log("Graphique des âges forcé mis à jour:", newData);
              }
            })
            .catch(error => {
              console.error("Erreur forçage graphique âges:", error);
            });
        }
      }
    }, 100);

    // Fonction pour forcer la mise à jour des graphiques
    async function forceUpdateCharts() {
      console.log("=== Forçage manuel des graphiques ===");

      // Forcer le graphique des âges
      try {
        const ageResponse = await fetch('/gpcrh/php/get_age_distribution.php');
        const ageData = await ageResponse.json();

        if (ageData.success && typeof ageChart !== 'undefined' && ageChart) {
          const distribution = ageData.age_distribution;
          const newAgeData = [
            distribution['<25'] || 0,
            distribution['25-30'] || 0,
            distribution['30-40'] || 0,
            distribution['40-50'] || 0,
            distribution['>50'] || 0
          ];

          ageChart.data.datasets[0].data = newAgeData;
          ageChart.update();
          console.log("✓ Graphique des âges mis à jour:", newAgeData);
        }
      } catch (error) {
        console.error("Erreur graphique âges:", error);
      }

      // Forcer le graphique de recrutement
      try {
        const currentYear = new Date().getFullYear();
        const recruitmentResponse = await fetch(`/gpcrh/php/get_recruitment_delay_by_month.php?year=${currentYear}`);
        const recruitmentData = await recruitmentResponse.json();

        if (recruitmentData.success && typeof recruitmentChart !== 'undefined' && recruitmentChart) {
          recruitmentChart.data.labels = recruitmentData.months;
          recruitmentChart.data.datasets[0].data = recruitmentData.delays;
          recruitmentChart.update();
          console.log("✓ Graphique de recrutement mis à jour:", recruitmentData.delays);
        }
      } catch (error) {
        console.error("Erreur graphique recrutement:", error);
      }

      alert("Graphiques actualisés ! Vérifiez la console pour les détails.");
    }
  </script>
  

</body>
</html>
