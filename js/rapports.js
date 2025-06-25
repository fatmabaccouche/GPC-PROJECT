// === Variables globales pour les graphiques ===
let ageChart, recruitmentChart;

// === Fonction pour initialiser les graphiques ===
function initializeCharts() {
  const ageChartElement = document.getElementById('ageChart');
  const recruitmentChartElement = document.getElementById('recruitmentChart');

  if (!ageChartElement || !recruitmentChartElement) {
    console.error("Éléments canvas non trouvés");
    return;
  }

  ageChart = new Chart(ageChartElement, {
    type: 'bar',
    data: {
      labels: ['<25', '25-30', '30-40', '40-50', '>50'],
      datasets: [{
        label: 'Répartition par tranches d’âge',
        data: [0, 0, 0, 0, 0],
        backgroundColor: '#007bff'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        title: { display: true, text: 'Répartition des âges' }
      }
    }
  });

  recruitmentChart = new Chart(recruitmentChartElement, {
    type: 'bar',
    data: {
      labels: [],
      datasets: [{
        label: 'Délai Moyen de Recrutement (jours)',
        data: [],
        backgroundColor: '#007bff'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        title: { display: true, text: 'Délai de Recrutement par Mois' }
      }
    }
  });
}

// === Fonction pour charger les données de répartition des âges ===
function loadAgeDistribution() {
  console.log("Chargement de la répartition des âges...");

  fetch('/gpcrh/php/get_age_distribution.php')
    .then(res => res.json())
    .then(data => {
      console.log("Résultat répartition des âges :", data);

      if (data.success && ageChart) {
        const distribution = data.age_distribution;
        const newData = [
          distribution['<25'] || 0,
          distribution['25-30'] || 0,
          distribution['30-40'] || 0,
          distribution['40-50'] || 0,
          distribution['>50'] || 0
        ];

        // Mettre à jour le graphique
        ageChart.data.datasets[0].data = newData;
        ageChart.update();

        console.log("Graphique des âges mis à jour:", newData);
        console.log(`Total: ${data.total_employees} employés, âge moyen: ${data.average_age} ans`);
      } else {
        console.error("Erreur API répartition des âges :", data.message);
      }
    })
    .catch(err => {
      console.error("Erreur répartition des âges :", err);
    });
}

// === Fonction pour charger les délais de recrutement par mois ===
function loadRecruitmentDelayByMonth() {
  console.log("Chargement des délais de recrutement par mois...");

  // Utiliser l'année actuelle par défaut
  const currentYear = new Date().getFullYear();

  fetch(`/gpcrh/php/get_recruitment_delay_by_month.php?year=${currentYear}`)
    .then(res => res.json())
    .then(data => {
      console.log("Résultat délais de recrutement par mois :", data);

      if (data.success && recruitmentChart) {
        // Mettre à jour le graphique
        recruitmentChart.data.labels = data.months;
        recruitmentChart.data.datasets[0].data = data.delays;
        recruitmentChart.update();

        console.log("Graphique des délais de recrutement mis à jour");
        console.log(`Mois: ${data.months.join(', ')}`);
        console.log(`Délais: ${data.delays.join(', ')} jours`);
        console.log(`Délai moyen annuel: ${data.average_delay} jours`);
      } else {
        console.error("Erreur API délais de recrutement par mois :", data.message);
      }
    })
    .catch(err => {
      console.error("Erreur délais de recrutement par mois :", err);
    });
}

// === Fonction pour charger le turnover ===
function loadTurnoverData() {
  fetch('/gpcrh/php/get_turnover.php')
    .then(res => res.json())
    .then(data => {
      const el = document.getElementById("turnover");
      if (!el) return;
      el.textContent = data.success ? data.turnover + " %" : "Erreur API";
    })
    .catch(err => {
      console.error("Erreur turnover :", err);
      const el = document.getElementById("turnover");
      if (el) el.textContent = "Erreur";
    });
}

// === Fonction pour charger la moyenne d'âge ===
function loadAverageAge() {
  fetch('/gpcrh/php/get_average_age.php')
    .then(res => res.json())
    .then(data => {
      const el = document.getElementById("age");
      if (!el) return;
      el.textContent = data.success ? data.average_age + " ans" : "Erreur API";
    })
    .catch(err => {
      console.error("Erreur moyenne âge :", err);
      const el = document.getElementById("age");
      if (el) el.textContent = "Erreur";
    });
}

// === Fonction pour charger le délai de recrutement (KPI seulement) ===
function loadRecruitmentDelay() {
  fetch('/gpcrh/php/get_average_recruitment_delay.php')
    .then(res => res.json())
    .then(data => {
      const el = document.getElementById("delai");
      if (!el) return;
      el.textContent = data.success ? data.recruitment_delay + " jours" : "Erreur API";

      // NE PAS mettre à jour le graphique ici - c'est fait par loadRecruitmentDelayByMonth()
    })
    .catch(err => {
      console.error("Erreur délai de recrutement :", err);
      const el = document.getElementById("delai");
      if (el) el.textContent = "Erreur";
    });
}

// === Fonction pour charger l'effectif moyen ===
function loadAverageStaff() {
  console.log("Chargement de l'effectif moyen...");

  fetch('/gpcrh/php/get_average_workforce.php')
    .then(res => res.json())
    .then(data => {
      console.log("Résultat effectif moyen :", data);
      const el = document.getElementById("effectif");
      if (!el) {
        console.error("Élément effectif non trouvé dans le DOM");
        return;
      }

      if (data.success) {
        el.textContent = data.average_workforce;
        console.log("Effectif moyen mis à jour:", data.average_workforce);
      } else {
        console.error("Erreur API effectif moyen :", data.message);
        el.textContent = "Erreur API";
      }
    })
    .catch(err => {
      console.error("Erreur effectif :", err);
      const el = document.getElementById("effectif");
      if (el) el.textContent = "Erreur";
    });
}

// === Fonction pour charger le nombre de stagiaires par an ===
function loadInternsPerYear() {
  console.log("Chargement du nombre de stagiaires par an...");

  // Utiliser l'année actuelle par défaut
  const currentYear = new Date().getFullYear();

  fetch(`/gpcrh/php/get_interns_per_year.php?year=${currentYear}`)
    .then(res => res.json())
    .then(data => {
      console.log("Résultat stagiaires par an :", data);
      const el = document.getElementById("interns");
      if (!el) {
        console.error("Élément interns non trouvé dans le DOM");
        return;
      }

      if (data.success) {
        el.textContent = data.interns_per_year;
        console.log("Stagiaires par an mis à jour:", data.interns_per_year);
      } else {
        console.error("Erreur API stagiaires par an :", data.message);
        el.textContent = "Erreur API";
      }
    })
    .catch(err => {
      console.error("Erreur stagiaires par an :", err);
      const el = document.getElementById("interns");
      if (el) el.textContent = "Erreur";
    });
}

// === Fonction pour charger le taux d'encadrement ===
function loadSupervisionRate() {
  console.log("Chargement du taux d'encadrement...");

  fetch('/gpcrh/php/get_supervision_rate.php')
    .then(res => res.json())
    .then(data => {
      console.log("Résultat taux d'encadrement :", data);
      const el = document.getElementById("encadrement");
      if (!el) {
        console.error("Élément encadrement non trouvé dans le DOM");
        return;
      }

      if (data.success) {
        el.textContent = data.supervision_rate + " %";
        console.log("Taux d'encadrement mis à jour:", data.supervision_rate + "%");
        console.log(`Détails: ${data.supervised_interns}/${data.total_interns} stagiaires encadrés`);
      } else {
        console.error("Erreur API taux d'encadrement :", data.message);
        el.textContent = "Erreur API";
      }
    })
    .catch(err => {
      console.error("Erreur taux d'encadrement :", err);
      const el = document.getElementById("encadrement");
      if (el) el.textContent = "Erreur";
    });
}

// === Export en PDF ===
function exportPDF() {
  const element = document.getElementById('rapport-section');
  const options = {
    margin: 0.5,
    filename: 'Rapports_RH.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
  };
  html2pdf().from(element).set(options).save();
}

// === Initialisation au chargement du DOM ===
document.addEventListener('DOMContentLoaded', () => {
  console.log("DOM chargé - Initialisation des rapports");

  setTimeout(() => {
    console.log("Initialisation des graphiques...");
    initializeCharts();

    console.log("Chargement de la répartition des âges...");
    loadAgeDistribution();

    console.log("Chargement des délais de recrutement par mois...");
    loadRecruitmentDelayByMonth();

    console.log("Chargement des données turnover...");
    loadTurnoverData();

    console.log("Chargement de la moyenne d'âge...");
    loadAverageAge();

    console.log("Chargement du délai de recrutement...");
    loadRecruitmentDelay();

    console.log("Chargement de l'effectif moyen...");
    loadAverageStaff();

    console.log("Chargement du nombre de stagiaires par an...");
    loadInternsPerYear();

    console.log("Chargement du taux d'encadrement...");
    loadSupervisionRate();
  }, 500);
});

// Fallback: recharger les données si jamais vides après chargement complet
window.addEventListener('load', () => {
  setTimeout(() => {
    const turnoverElement = document.getElementById("turnover");
    const ageElement = document.getElementById("age");

    if (turnoverElement && turnoverElement.textContent === "-- %") {
      console.log("Turnover toujours vide, nouvelle tentative...");
      loadTurnoverData();
    }

    if (ageElement && ageElement.textContent === "-- ans") {
      console.log("Moyenne d'âge toujours vide, nouvelle tentative...");
      loadAverageAge();
    }

    // Forcer le rechargement des graphiques
    console.log("Rechargement forcé du graphique des âges...");
    loadAgeDistribution();

    console.log("Rechargement forcé du graphique des délais de recrutement...");
    loadRecruitmentDelayByMonth();

    const delaiElement = document.getElementById("delai");
    if (delaiElement && delaiElement.textContent === "-- jours") {
      console.log("Délai de recrutement toujours vide, nouvelle tentative...");
      loadRecruitmentDelay();
    }

    const effectifElement = document.getElementById("effectif");
    if (effectifElement && effectifElement.textContent === "--") {
      console.log("Effectif moyen toujours vide, nouvelle tentative...");
      loadAverageStaff();
    }

    const internsElement = document.getElementById("interns");
    if (internsElement && internsElement.textContent === "--") {
      console.log("Stagiaires par an toujours vide, nouvelle tentative...");
      loadInternsPerYear();
    }

    const encadrementElement = document.getElementById("encadrement");
    if (encadrementElement && encadrementElement.textContent === "-- %") {
      console.log("Taux d'encadrement toujours vide, nouvelle tentative...");
      loadSupervisionRate();
    }

  }, 1000);
});


