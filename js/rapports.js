// === Initialisation des graphiques ===
const turnoverChart = new Chart(document.getElementById('turnoverChart'), {
  type: 'line',
  data: {
    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
    datasets: [{
      label: 'Taux de Turnover (%)',
      data: [10, 12, 8, 11, 9, 12],
      borderColor: '#007bff',
      backgroundColor: 'rgba(0,123,255,0.2)',
      fill: true
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: { display: true, text: 'Évolution du Turnover' }
    }
  }
});

const ageChart = new Chart(document.getElementById('ageChart'), {
  type: 'bar',
  data: {
    labels: ['<25', '25-30', '30-40', '40-50', '>50'],
    datasets: [{
      label: 'Répartition par tranches d’âge',
      data: [10, 30, 45, 20, 5],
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

const recruitmentChart = new Chart(document.getElementById('recruitmentChart'), {
  type: 'bar',
  data: {
    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
    datasets: [{
      label: 'Délai Moyen de Recrutement (jours)',
      data: [30, 28, 25, 22, 26, 24],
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
