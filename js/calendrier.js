const calendarContainer = document.getElementById("calendar");
const modal = document.getElementById("eventModal");
const modalDate = document.getElementById("modalDate");
const eventText = document.getElementById("eventText");
const saveButton = document.getElementById("saveEvent");
const deleteButton = document.getElementById("deleteEvent");
const closeButton = document.querySelector(".close");

let currentYear = new Date().getFullYear();
let currentMonth = new Date().getMonth();
const monthNames = [
  "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
  "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
];
const weekdays = ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"];

let events = {}; // indexé par date, chaque date = tableau d'événements
let activeDate = "";

console.log('🗓️ Calendrier initialisé pour l\'année:', currentYear);

// 🔁 Récupération des événements depuis le backend
console.log('📡 Chargement des événements...');
fetch('../php/get_events.php')
  .then(res => {
    console.log('📡 Réponse reçue, status:', res.status);
    return res.json();
  })
  .then(data => {
    console.log('📡 Données reçues:', data);
    if (data.success) {
      // Transformation : tableau d’objets => objet indexé par date avec tableau d’événements
      data.events.forEach(event => {
        if (!events[event.date]) {
          events[event.date] = [];
        }
        events[event.date].push(event);
      });
      console.log("✅ Événements indexés par date :", events);
      console.log(`📊 Total événements: ${data.events.length}`);
      generateCalendar();
    } else {
      console.error("❌ Erreur dans la réponse du serveur:", data);
    }
  })
  .catch(error => {
    console.error("❌ Erreur fetch :", error);
    // Générer le calendrier même sans événements
    generateCalendar();
  });

// 💾 Sauvegarde des événements manuels (optionnel/localStorage)
function saveEvents() {
  localStorage.setItem("calendarEvents", JSON.stringify(events));
}

// 🪟 Ouvre le modal de l’événement manuel
function openModal(dateStr, dayDiv) {
  activeDate = dateStr;
  modalDate.textContent = `Événement pour le ${dateStr}`;

  // Si plusieurs événements, concatène les titres dans la zone texte
  if (events[dateStr]) {
    eventText.value = events[dateStr].map(e => e.title).join("\n");
  } else {
    eventText.value = "";
  }

  modal.style.display = "block";

  saveButton.onclick = () => {
    const note = eventText.value.trim();
    if (note !== "") {
      // Remplace tous les événements du jour par un seul "autre"
      events[dateStr] = [{ type: "other", title: note }];
      dayDiv.classList.add("event-day", "event-other");
      dayDiv.title = note;
    } else {
      delete events[dateStr];
      dayDiv.classList.remove("event-day", "event-other");
      dayDiv.removeAttribute("title");
    }
    saveEvents();
    modal.style.display = "none";
  };

  deleteButton.onclick = () => {
    delete events[dateStr];
    dayDiv.classList.remove("event-day", "event-other");
    dayDiv.removeAttribute("title");
    saveEvents();
    modal.style.display = "none";
  };
}

closeButton.onclick = () => { modal.style.display = "none"; };
window.onclick = (e) => {
  if (e.target === modal) modal.style.display = "none";
};

// 📅 Crée un mois entier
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

  // Espacement du premier jour
  for (let i = 0; i < firstDay; i++) {
    daysDiv.appendChild(document.createElement("div"));
  }

  for (let day = 1; day <= daysInMonth; day++) {
    const dayDiv = document.createElement("div");
    dayDiv.textContent = day;

    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

    if (events[dateStr]) {
      // Affiche la liste des titres concaténés dans le tooltip
      const titles = events[dateStr].map(e => e.title).join(", ");
      dayDiv.classList.add("event-day");
      // Si plusieurs types, on peut prendre le premier pour la classe CSS (à améliorer si besoin)
      dayDiv.classList.add(`event-${events[dateStr][0].type}`);
      dayDiv.title = titles;
    }

    dayDiv.addEventListener("click", () => openModal(dateStr, dayDiv));
    daysDiv.appendChild(dayDiv);
  }

  monthDiv.appendChild(daysDiv);
  return monthDiv;
}

// 📆 Génère les 12 mois de l’année
function generateCalendar() {
  console.log('🗓️ Génération du calendrier pour l\'année:', currentYear);
  calendarContainer.innerHTML = '';

  for (let month = 0; month < 12; month++) {
    console.log(`📅 Création du mois: ${monthNames[month]} ${currentYear}`);
    const monthEl = createMonth(currentYear, month);
    calendarContainer.appendChild(monthEl);
  }

  console.log('✅ Calendrier généré avec succès');
}
