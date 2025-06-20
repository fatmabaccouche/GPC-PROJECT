document.addEventListener('DOMContentLoaded', () => {
  const yearSelect = document.getElementById("yearSelect");
  let selectedYear = yearSelect.value;

  // Fonction pour charger le turnover (extrait du fetch que tu as)
  function loadTurnover() {
    fetch('../php/get_turnover.php')
      .then(res => res.json())
      .then(data => {
        console.log("Résultat turnover :", data);
        if (data.success) {
          const ctx = document.getElementById('turnoverChart').getContext('2d');
          new Chart(ctx, {
            type: 'doughnut',
            data: {
              labels: ['Employés partis', 'Employés restants'],
              datasets: [{
                data: [data.quitte, data.total - data.quitte],
                backgroundColor: ['#2d79f3', '#ffc107'],
                borderWidth: 1
              }]
            },
            options: {
              responsive: true,
              plugins: {
                title: {
                  display: true,
                  text: `Taux de turnover : ${data.turnover}%`,
                  font: { size: 18 }
                },
                legend: { position: 'bottom' }
              }
            }
          });
        } else {
          console.error('Erreur serveur turnover:', data.message);
          document.getElementById('turnoverChartContainer').innerHTML = '<p>Erreur serveur</p>';
        }
      })
      .catch(error => {
        console.error('Erreur fetch turnover:', error);
        document.getElementById('turnoverChartContainer').innerHTML = '<p>Erreur de connexion</p>';
      });
  }

  // Ta fonction déjà écrite pour délai de recrutement
  function loadRecruitmentDelay(year) {
    fetch(`../php/get_recruitment_delay.php?year=${year}`)
      .then(res => res.json())
      .then(data => {
        console.log("Résultat délai recrutement :", data);
        const container = document.getElementById('recruitmentDelayChart').parentNode;
        container.innerHTML = '<canvas id="recruitmentDelayChart"></canvas>';
        const ctx = document.getElementById('recruitmentDelayChart').getContext('2d');
        if (data.success) {
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: data.mois,
              datasets: [{
                label: 'Délai moyen (jours)',
                data: data.delais,
                backgroundColor: '#3498db'
              }]
            },
            options: {
              responsive: true,
              plugins: {
                title: {
                  display: true,
                  text: "Délai Moyen de Recrutement par Mois",
                  font: { size: 18 }
                },
                legend: { display: false }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  title: { display: true, text: 'Jours' }
                }
              }
            }
          });
        } else {
          console.error('Erreur serveur délai recrutement:', data.message);
          container.innerHTML += '<p>Erreur serveur</p>';
        }
      })
      .catch(error => {
        console.error('Erreur fetch délai recrutement:', error);
        const container = document.getElementById('recruitmentDelayChart').parentNode;
        container.innerHTML += '<p>Erreur de connexion</p>';
      });
  }

  // Ta fonction pour le nombre de stagiaires par mois
  function loadInternsPerMonth(year) {
    fetch(`../php/get_interns_per_month.php?year=${year}`)
      .then(res => res.json())
      .then(data => {
        console.log("Nombre stagiaires par mois :", data);
        const container = document.getElementById('internsChart').parentNode;
        container.innerHTML = '<canvas id="internsChart"></canvas>';
        const ctx = document.getElementById('internsChart').getContext('2d');
        if (data.success) {
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: data.mois,
              datasets: [{
                label: 'Nombre de stagiaires',
                data: data.counts,
                backgroundColor: '#2d79f3'
              }]
            },
            options: {
              responsive: true,
              plugins: {
                title: {
                  display: true,
                  text: 'Nombre de Stagiaires par Mois',
                  font: { size: 18 }
                },
                legend: { display: false }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  title: { display: true, text: 'Nombre' }
                }
              }
            }
          });
        } else {
          container.innerHTML += '<p>Erreur serveur</p>';
        }
      })
      .catch(error => {
        console.error('Erreur fetch stagiaires:', error);
        const container = document.getElementById('internsChart').parentNode;
        container.innerHTML += '<p>Erreur de connexion</p>';
      });
  }

  // Chargement initial
  loadTurnover();
  loadRecruitmentDelay(selectedYear);
  loadInternsPerMonth(selectedYear);

  // Écoute changement année
  yearSelect.addEventListener('change', () => {
    selectedYear = yearSelect.value;
    loadRecruitmentDelay(selectedYear);
    loadInternsPerMonth(selectedYear);
  });
});
