const calendarContainer = document.getElementById("calendar");
const modal = document.getElementById("eventModal");
const modalDate = document.getElementById("modalDate");
const eventText = document.getElementById("eventText");
const saveButton = document.getElementById("saveEvent");
const deleteButton = document.getElementById("deleteEvent");
const closeButton = document.querySelector(".close");

const currentYear = new Date().getFullYear();
const monthNames = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
const weekdays = ["Dim", "Lun", "Mar", "Mer", "Jeu", "Ven", "Sam"];
const events = JSON.parse(localStorage.getItem("calendarEvents") || "{}");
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
  if (e.target === modal) {
    modal.style.display = "none";
  }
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

// Générer tous les mois
for (let month = 0; month < 12; month++) {
  const monthEl = createMonth(currentYear, month);
  calendarContainer.appendChild(monthEl);
}
