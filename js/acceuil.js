document.addEventListener("DOMContentLoaded", () => {
  // Redirections dynamiques
  const prioritesCard = document.getElementById("prioritesCard");
  const objectifCard = document.getElementById("objectifCard");
  const evenementCard = document.getElementById("EvenementCard");
  const activiteCard = document.getElementById("ActiviteCard");

  if (prioritesCard) {
    prioritesCard.addEventListener("click", () => {
      window.location.href = "../html/propriete.html";
    });
  }

  if (objectifCard) {
    objectifCard.addEventListener("click", () => {
      window.location.href = "../html/objectif.html";
    });
  }

  if (evenementCard) {
    evenementCard.addEventListener("click", () => {
      window.location.href = "../html/evenement.html";
    });
  }

  if (activiteCard) {
    activiteCard.addEventListener("click", () => {
      window.location.href = "../html/activite.html";
    });
  }
});
