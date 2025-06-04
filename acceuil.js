// Script de base pour interactions futures
console.log("Dashboard RH chargé");

// Exemple : marquer l'onglet actif
const buttons = document.querySelectorAll('.sidebar button');
buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});









<script>
  document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', event => {
      event.preventDefault(); // empêche le lien de changer de page immédiatement

      const target = card.dataset.target;

      // Tu peux ici rediriger, afficher une modale, ou lancer une action
      switch (target) {
        case 'catalogue':
          window.location.href = 'catalogue.html';
          break;
        case 'calendrier':
          window.location.href = 'calendrier.html';
          break;
        case 'detail':
          window.location.href = 'detail-formation.html';
          break;
        case 'dashboard':
          window.location.href = 'dashboard.html';
          break;
        case 'suivi':
          window.location.href = 'suivi-employe.html';
          break;
        default:
          alert('Fonction non encore disponible.');
      }
    });
  });
</script>




document.querySelectorAll('.card').forEach(card => {
  card.addEventListener('click', event => {
    event.preventDefault(); // Bloque le lien par défaut

    const target = card.dataset.target;

    // Redirection en fonction de la carte
    switch (target) {
      case 'catalogue':
        window.location.href = 'catalogue.html';
        break;
      case 'calendrier':
        window.location.href = 'calendrier.html';
        break;
      case 'detail':
        window.location.href = 'detail.html';
        break;
      case 'dashboard':
        window.location.href = 'dashboard.html';
        break;
      case 'suivi':
        window.location.href = 'suivi.html';
        break;
      default:
        alert('Page non trouvée.');
    }
  });
});

// Données mensuelles
const months = ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin", "Juil", "Août", "Sep", "Oct", "Nov", "Déc"];

function createLineChart(canvasId, label, data, color) {
  const ctx = document.getElementById(canvasId).getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: months,
      datasets: [{
        label: label,
        data: data,
        fill: false,
        borderColor: color,
        tension: 0.3,
        pointBackgroundColor: color,
        pointBorderColor: '#fff',
        pointRadius: 4,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
}

function createBarChart(canvasId, label, data, color) {
  const ctx = document.getElementById(canvasId).getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: months,
      datasets: [{
        label: label,
        data: data,
        backgroundColor: color
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
}

window.onload = () => {
  createLineChart('turnoverChart', 'Turnover (%)', [12, 10, 15, 9, 14, 8, 11, 13, 9, 10, 12, 14], '#e63946');
  createLineChart('ageChart', 'Moyenne d\'âge', [35, 36, 34, 35, 37, 38, 36, 35, 34, 33, 34, 35], '#457b9d');
  createLineChart('salaireChart', 'Masse Salariale (k€)', [150, 155, 160, 162, 158, 170, 175, 180, 185, 190, 195, 200], '#2a9d8f');
  createBarChart('delaiChart', 'Délai moyen recrutement (jours)', [20, 18, 22, 21, 19, 17, 20, 22, 24, 23, 21, 19], '#ffb703');
  createBarChart('effectifChart', 'Effectif moyen', [80, 85, 87, 90, 88, 86, 89, 91, 93, 95, 97, 100], '#118ab2');
  createBarChart('stagiaireChart', 'Stagiaires/an', [5, 6, 7, 8, 7, 6, 5, 6, 7, 8, 9, 10], '#fb8500');
  createLineChart('encadrementChart', 'Taux d\'encadrement (%)', [70, 72, 74, 73, 75, 77, 76, 78, 80, 82, 83, 85], '#6a4c93');
};


//calendrier
// Récupère l'élément HTML qui contiendra le calendrier
const calendarContainer = document.getElementById("calendar");

// Noms des mois et des jours en français
const monthNames = [
  "Janvier", "Février", "Mars", "Avril",
  "Mai", "Juin", "Juillet", "Août",
  "Septembre", "Octobre", "Novembre", "Décembre"
];
const weekdays = ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"];

// Année en cours
const currentYear = new Date().getFullYear();

// Objet pour stocker les événements
const events = {
  // Format : '2025-05-01': 'Fête du travail'
};

// Fonction pour créer un mois donné
function createMonth(year, month) {
  const date = new Date(year, month, 1);
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const firstDay = date.getDay();

  const monthDiv = document.createElement("div");
  monthDiv.className = "month";

  const title = document.createElement("h2");
  title.textContent = monthNames[month];
  monthDiv.appendChild(title);

  const weekdaysDiv = document.createElement("div");
  weekdaysDiv.className = "weekdays";
  weekdays.forEach(day => {
    const dayDiv = document.createElement("div");
    dayDiv.textContent = day;
    weekdaysDiv.appendChild(dayDiv);
  });
  monthDiv.appendChild(weekdaysDiv);

  const daysDiv = document.createElement("div");
  daysDiv.className = "days";

  for (let i = 0; i < firstDay; i++) {
    daysDiv.appendChild(document.createElement("div"));
  }

  for (let day = 1; day <= daysInMonth; day++) {
    const dayDiv = document.createElement("div");
    dayDiv.textContent = day;
    const dateStr = ${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')};

    if (events[dateStr]) {
      dayDiv.classList.add("event-day");
      dayDiv.title = events[dateStr];
    }

    dayDiv.addEventListener("click", () => {
      const note = prompt(Ajouter/modifier un événement pour le ${dateStr}:, events[dateStr] || "");
      if (note !== null) {
        if (note.trim() !== "") {
          events[dateStr] = note;
          dayDiv.classList.add("event-day");
          dayDiv.title = note;
        } else {
          delete events[dateStr];
          dayDiv.classList.remove("event-day");
          dayDiv.removeAttribute("title");
        }
      }
    });

    daysDiv.appendChild(dayDiv);
  }

  monthDiv.appendChild(daysDiv);
  return monthDiv;
}

// Génère les 12 mois de l'année
for (let month = 0; month < 12; month++) {
  const monthEl = createMonth(currentYear, month);
  calendarContainer.appendChild(monthEl);
}