<<<<<<< HEAD

=======
const buttons = document.querySelectorAll('.sidebar button');
const pages = document.querySelectorAll('.main > div[id]'); // Toutes les div avec un id dans .main

buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    // Gérer l’état actif du bouton
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Masquer toutes les pages
    pages.forEach(page => page.style.display = 'none');

    // Afficher la page correspondante
    const targetId = btn.getAttribute('data-target');
    const targetPage = document.getElementById(targetId);
    if (targetPage) {
      targetPage.style.display = 'block';
    }
  });
});

// Initialisation : afficher la page par défaut
window.addEventListener('DOMContentLoaded', () => {
  if (pages.length > 0) {
    pages.forEach(page => page.style.display = "none");
    const defaultPage = document.getElementById("accueil");
    if (defaultPage) defaultPage.style.display = "block";

    // Mettre le bouton correspondant en actif
    buttons.forEach(btn => {
      if (btn.getAttribute('data-target') === 'accueil') {
        btn.classList.add('active');
      }
    });
  }
});
>>>>>>> 12d19f71939120c57a66cb98e2c32b7ff7990d85


/*indicateur*/
document.addEventListener("DOMContentLoaded", function () {
  const welcomeText = document.getElementById("welcome-message");
  if (welcomeText) {
    welcomeText.textContent = "Bienvenue sur le tableau de bord RH";
  }

  const stats = {
    recrutements: 8,
    stagiaires: 4,
    formations: 3,
  };

  const recrutementEl = document.getElementById("stat-recrutements");
  const stagiairesEl = document.getElementById("stat-stagiaires");
  const formationsEl = document.getElementById("stat-formations");

  if (recrutementEl) recrutementEl.textContent = stats.recrutements;
  if (stagiairesEl) stagiairesEl.textContent = stats.stagiaires;
  if (formationsEl) formationsEl.textContent = stats.formations;

  const sidebarLinks = document.querySelectorAll(".sidebar a");
  const pages = document.querySelectorAll(".page");

  sidebarLinks.forEach(link => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = this.getAttribute("href").substring(1);

      pages.forEach(page => {
        page.style.display = "none";
      });

      const targetPage = document.getElementById(targetId);
      if (targetPage) {
        targetPage.style.display = "block";
      }

      sidebarLinks.forEach(l => l.classList.remove("active"));
      this.classList.add("active");
    });
  });

  if (pages.length > 0) {
    pages.forEach(page => (page.style.display = "none"));
    const defaultPage = document.getElementById("accueil");
    if (defaultPage) defaultPage.style.display = "block";
    const accueilLink = document.querySelector('.sidebar a[href="#accueil"]');
    if (accueilLink) accueilLink.classList.add("active");
  }
});


/*formation*/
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


<<<<<<< HEAD
=======

>>>>>>> 9944d8c72e17b2dc1a61636098d9f319c1c1ae28
//calendrier
const calendarContainer = document.getElementById("calendar");
const monthNames = [
  "Janvier", "Février", "Mars", "Avril",
  "Mai", "Juin", "Juillet", "Août",
  "Septembre", "Octobre", "Novembre", "Décembre"
];
const weekdays = ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"];
const currentYear = new Date().getFullYear();
const events = JSON.parse(localStorage.getItem("calendarEvents") || "{}");

const modal = document.getElementById("eventModal");
const modalDate = document.getElementById("modalDate");
const eventText = document.getElementById("eventText");
const saveButton = document.getElementById("saveEvent");
const deleteButton = document.getElementById("deleteEvent");
const closeButton = document.querySelector(".close");

let activeDate = "";

function saveEvents() {
  localStorage.setItem("calendarEvents", JSON.stringify(events));
}

function openModal(dateStr, dayDiv) {
  activeDate = dateStr;
  modalDate.textContent = `Événement pour le ${dateStr}`;

  eventText.value = events[dateStr] || "";
  modal.style.display = "block";

  saveButton.onclick = () => {
    const note = eventText.value.trim();
    if (note !== "") {
      events[dateStr] = note;
      dayDiv.classList.add("event-day");
      dayDiv.title = note;
    } else {
      delete events[dateStr];
      dayDiv.classList.remove("event-day");
      dayDiv.removeAttribute("title");
    }
    saveEvents();
    modal.style.display = "none";
  };

  deleteButton.onclick = () => {
    delete events[dateStr];
    dayDiv.classList.remove("event-day");
    dayDiv.removeAttribute("title");
    saveEvents();
    modal.style.display = "none";
  };
}

closeButton.onclick = () => {
  modal.style.display = "none";
};

window.onclick = (e) => {
  if (e.target === modal) modal.style.display = "none";
};

function createMonth(year, month) {
  const date = new Date(year, month, 1);
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const firstDay = new Date(year, month, 1).getDay();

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
    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

    if (events[dateStr]) {
      dayDiv.classList.add("event-day");
      dayDiv.title = events[dateStr];
    }

    dayDiv.addEventListener("click", () => openModal(dateStr, dayDiv));
    daysDiv.appendChild(dayDiv);
  }

  monthDiv.appendChild(daysDiv);
  return monthDiv;
}

for (let month = 0; month < 12; month++) {
  const monthEl = createMonth(currentYear, month);
  calendarContainer.appendChild(monthEl);
}
