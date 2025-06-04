/*sidebar button*/
const buttons = document.querySelectorAll('.sidebar button');

buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

/*a*/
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
