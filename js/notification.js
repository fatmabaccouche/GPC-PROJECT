function ajouterNotification(titre, message) {
  let notifications = JSON.parse(localStorage.getItem("notifications") || "[]");

  notifications.unshift({
    id: Date.now(),
    title: titre,
    message: message,
    date: new Date().toLocaleString()
  });

  localStorage.setItem("notifications", JSON.stringify(notifications));
}
