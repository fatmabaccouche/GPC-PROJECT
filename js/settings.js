// Appliquer thème dynamiquement
function applyTheme(theme) {
  document.body.classList.remove("light-theme", "dark-theme");
  document.body.classList.add(`${theme}-theme`);
  localStorage.setItem("rhTheme", theme); // on sauvegarde directement ici aussi
}

// Enregistrer préférences
function savePreferences() {
  const theme = document.getElementById("theme").value;
  const notifEmail = document.getElementById("notifEmail").checked;
  const notifSystem = document.getElementById("notifSystem").checked;

  localStorage.setItem("rhNotifications", JSON.stringify({ notifEmail, notifSystem }));
  applyTheme(theme); // on applique immédiatement
  alert("Préférences enregistrées !");
}

// Enregistrer profil RH
function updateProfile() {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;

  if (name && email && password) {
    localStorage.setItem("rhProfile", JSON.stringify({ name, email }));
    alert("Profil mis à jour !");
  } else {
    alert("Veuillez remplir tous les champs.");
  }
}

// Charger les préférences au démarrage
document.addEventListener("DOMContentLoaded", () => {
  const savedTheme = localStorage.getItem("rhTheme") || "light";
  applyTheme(savedTheme);
  document.getElementById("theme").value = savedTheme;

  const profile = JSON.parse(localStorage.getItem("rhProfile") || "{}");
  document.getElementById("name").value = profile.name || "";
  document.getElementById("email").value = profile.email || "";

  const notifications = JSON.parse(localStorage.getItem("rhNotifications") || "{}");
  document.getElementById("notifEmail").checked = notifications.notifEmail || false;
  document.getElementById("notifSystem").checked = notifications.notifSystem || false;
});
