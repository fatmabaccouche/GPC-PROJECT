document.addEventListener("DOMContentLoaded", () => {
  console.log("Script acceuil.js chargé");

  // Redirections dynamiques
  const auditCard = document.getElementById("auditCard");
  const documentsCard = document.getElementById("documentsCard");
  const prioritesCard = document.getElementById("prioritesCard");
  const objectifCard = document.getElementById("objectifCard");
  const tendancesCard = document.getElementById("tendancesCard");

  console.log("Éléments trouvés:", {
    auditCard: !!auditCard,
    documentsCard: !!documentsCard,
    prioritesCard: !!prioritesCard,
    tendancesCard: !!tendancesCard
  });

  if (auditCard) {
    console.log("Ajout event listener pour auditCard");
    auditCard.addEventListener("click", () => {
      console.log("Clic sur auditCard détecté");
      window.location.href = "../acceuil/audit.php";
    });
  } else {
    console.log("auditCard non trouvé");
  }

  if (documentsCard) {
    documentsCard.addEventListener("click", () => {
      window.location.href = "../acceuil/documents.php";
    });
  }

  if (prioritesCard) {
    prioritesCard.addEventListener("click", (e) => {
      e.preventDefault(); // Empêcher le comportement par défaut
      console.log("🔄 Clic sur Priorités du jour détecté");
      console.log("📍 Redirection vers: priorite.php");

      // Essayer plusieurs méthodes de redirection
      try {
        window.location.href = "priorite.php";
      } catch (error) {
        console.error("Erreur de redirection:", error);
        // Méthode alternative
        window.location.assign("priorite.php");
      }
    });
  }

  if (objectifCard) {
    objectifCard.addEventListener("click", () => {
      console.log("🎯 Clic sur Culture et Valeurs détecté");
      window.location.href = "culture-valeurs.php";
    });
  }

  if (tendancesCard) {
    tendancesCard.addEventListener("click", () => {
      console.log("📈 Clic sur Tendances RH détecté");
      window.location.href = "tendances-rh.php";
    });
  }
});
