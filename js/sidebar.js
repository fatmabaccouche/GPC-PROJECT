document.addEventListener('DOMContentLoaded', () => {
  // On attend que la sidebar soit injectée en DOM
  // pour appliquer la classe active en fonction de la page
  const interval = setInterval(() => {
    const links = document.querySelectorAll('.sidebar a.sidebar-btn');
    if (links.length > 0) {
      clearInterval(interval);

      const currentPage = window.location.pathname.split('/').pop();

      links.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      });
    }
  }, 100); // on teste toutes les 100ms tant que sidebar n'est pas injectée
});
