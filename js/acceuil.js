document.addEventListener("DOMContentLoaded", () => {
  // Animation légère au survol des cartes RH
  const cards = document.querySelectorAll(".card");
  cards.forEach(card => {
    card.addEventListener("mouseenter", () => {
      card.style.boxShadow = "0 6px 20px rgba(0, 0, 0, 0.2)";
      card.style.transform = "scale(1.02)";
    });

    card.addEventListener("mouseleave", () => {
      card.style.boxShadow = "0 3px 10px rgba(0, 0, 0, 0.1)";
      card.style.transform = "scale(1)";
    });

    // Ajout d'un clic spécifique pour la carte priorités
    card.addEventListener("click", () => {
      const title = card.querySelector("h3")?.textContent || "Carte";

      if (card.id === "prioritesCard") {
        // Redirige vers propriete.html pour la carte priorités
        window.location.href = "propriete.html";
      } else {
        alert(`Ouverture de : ${title}`);
      }
    });
  });

  // Animation sur les chiffres RH (facultatif)
  const animateCounters = () => {
    document.querySelectorAll(".info-card h2").forEach(counter => {
      const target = +counter.textContent.replace("+", "");
      let count = 0;
      const speed = 20;

      const update = () => {
        count += Math.ceil(target / speed);
        if (count >= target) {
          counter.textContent = "+" + target;
        } else {
          counter.textContent = "+" + count;
          requestAnimationFrame(update);
        }
      };
      update();
    });
  };

  animateCounters();
});
document.addEventListener("DOMContentLoaded", () => {
  // ... ton code existant ...

  // Simulation d'une extraction depuis le calendrier
  const upcoming = [
    "Réunion RH - 14 juin",
    "Formation leadership - 18 juin",
  ];
  const recent = [
    "Intégration des nouveaux stagiaires",
    "Formation \"Excel avancé\"",
  ];

  const updateList = (id, items) => {
    const ul = document.getElementById(id);
    if (!ul) return;
    ul.innerHTML = "";
    items.forEach(item => {
      const li = document.createElement("li");
      li.textContent = item;
      ul.appendChild(li);
    });
  };

  updateList("upcoming-events", upcoming);
  updateList("recent-activities", recent);
});
 
