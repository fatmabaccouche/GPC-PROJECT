const form = document.getElementById('indicateurForm');
const moisInput = document.getElementById('mois');
const recrutementsInput = document.getElementById('recrutements');
const departInput = document.getElementById('depart');
const formationsInput = document.getElementById('formations');

// Données
const labels = [];
const dataRecrutement = [];
const dataDepart = [];
const dataFormation = [];

// Graphiques
const chartRecrutement = new Chart(document.getElementById('chartRecrutement'), {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Recrutements',
      data: dataRecrutement,
      backgroundColor: '#1e417b'
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: 'Recrutements par mois'
      }
    }
  }
});

const chartTurnover = new Chart(document.getElementById('chartTurnover'), {
  type: 'line',
  data: {
    labels,
    datasets: [{
      label: 'Départs',
      data: dataDepart,
      fill: false,
      borderColor: '#e63946',
      tension: 0.1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: 'Départs mensuels'
      }
    }
  }
});

const chartFormation = new Chart(document.getElementById('chartFormation'), {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Formations',
      data: dataFormation,
      backgroundColor: '#2a9d8f'
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: 'Formations dispensées par mois'
      }
    }
  }
});

form.addEventListener('submit', function (e) {
  e.preventDefault();

  const mois = moisInput.value;
  const recrutements = parseInt(recrutementsInput.value);
  const depart = parseInt(departInput.value);
  const formations = parseInt(formationsInput.value);

  const moisLabel = new Date(mois + "-01").toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });

  if (labels.includes(moisLabel)) {
    alert("Ce mois est déjà saisi !");
    return;
  }

  labels.push(moisLabel);
  dataRecrutement.push(recrutements);
  dataDepart.push(depart);
  dataFormation.push(formations);

  chartRecrutement.update();
  chartTurnover.update();
  chartFormation.update();

  form.reset();
});
