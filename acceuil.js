/*sidebar button*/
const buttons = document.querySelectorAll('.sidebar button');

buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });

  if (pages.length > 0) {
    pages.forEach(page => (page.style.display = "none"));
    const defaultPage = document.getElementById("accueil");
    if (defaultPage) defaultPage.style.display = "block";
    const accueilLink = document.querySelector('.sidebar a[href="#accueil"]');
    if (accueilLink) accueilLink.classList.add("active");
  }
});
/*employés*/
function voirPlus(nom) {
  alert("Détails de l'employé : " + nom);
}
