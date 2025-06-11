// Gestion des boutons de sidebar
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.sidebar button');

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  // Initialisation de la page par défaut si elle existe
  const pages = document.querySelectorAll('.page');
  if (pages.length > 0) {
    pages.forEach(page => page.style.display = "none");
    const defaultPage = document.getElementById("accueil");
    if (defaultPage) defaultPage.style.display = "block";

    buttons.forEach(btn => {
      if (btn.getAttribute('data-target') === 'accueil') {
        btn.classList.add('active');
      }
    });
  }

  // Mise à jour message d'accueil
  const welcomeText = document.getElementById("welcome-message");
  if (welcomeText) {
    welcomeText.textContent = "Bienvenue sur le tableau de bord RH";
  }

  // Remplir les stats (si existants)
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

  // Navigation entre les pages
  const sidebarLinks = document.querySelectorAll(".sidebar a");
  sidebarLinks.forEach(link => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = this.getAttribute("href").substring(1);

      const pages = document.querySelectorAll(".page");
      pages.forEach(page => page.style.display = "none");

      const targetPage = document.getElementById(targetId);
      if (targetPage) targetPage.style.display = "block";

      sidebarLinks.forEach(l => l.classList.remove("active"));
      this.classList.add("active");
    });
  });

  // Gestion des cartes cliquables
  document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', event => {
      event.preventDefault();
      const target = card.dataset.target;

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

  // Gestion du formulaire de login (si présent)
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');
  if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type');
      passwordInput.setAttribute('type', type === 'password' ? 'text' : 'password');
      togglePassword.textContent = type === 'password' ? '🙈' : '👁️';
    });
  }

  const form = document.getElementById('loginForm');
  if (form) {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = document.getElementById('email')?.value.trim();
      const password = passwordInput?.value.trim();

      if (!email) {
        alert('Please enter your email.');
        return;
      }
      if (!password || password.length < 6) {
        alert('Password must be at least 6 characters.');
        return;
      }

      alert('Login submitted!\nEmail: ' + email + '\nPassword: ' + password);
    });
  }
});
const buttons = document.querySelectorAll('.sidebar button');
buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const url = btn.getAttribute('data-url');
    if(url) {
      window.location.href = url;
    }
  });
});
