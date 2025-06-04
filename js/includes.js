function loadHTML(selector, file) {
  fetch(file)
    .then(response => response.text())
    .then(data => {
      document.querySelector(selector).innerHTML = data;
    })
    .catch(error => console.error(`Erreur lors du chargement de ${file} :`, error));
}

// Appelle ces fonctions une fois que la page est chargée
document.addEventListener("DOMContentLoaded", () => {
  loadHTML(".sidebar-container", "../includes/sidebar.html");
  loadHTML(".header-container", "../includes/header.html");
});
