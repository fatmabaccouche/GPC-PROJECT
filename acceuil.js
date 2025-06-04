/*sidebar button*/
const buttons = document.querySelectorAll('.sidebar button');

buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});
/*employés*/
function voirPlus(nom) {
  alert("Détails de l'employé : " + nom);
}
