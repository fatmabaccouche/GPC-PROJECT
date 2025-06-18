document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("modal");
  const addBtn = document.getElementById("addStagiaireBtn");
  const cancelBtn = document.getElementById("cancelBtn");
  const form = document.getElementById("stagiaireForm");

  if (!modal || !addBtn || !cancelBtn || !form) {
    console.error("Un ou plusieurs éléments requis sont introuvables dans le DOM.");
    return;
  }

  addBtn.addEventListener("click", () => {
    modal.classList.remove("hidden");
  });

  cancelBtn.addEventListener("click", () => {
    modal.classList.add("hidden");
    form.reset();
  });

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("../php/ajouterstagiaire.php", {
      method: "POST",
      body: formData,
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`Erreur HTTP : ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        alert("Stagiaire ajouté avec succès !");
        location.reload();
      } else {
        alert("Erreur : " + (data.message || "Une erreur est survenue."));
      }
    })
    .catch(error => {
      console.error("Erreur réseau ou serveur :", error);
      alert("Erreur lors de l'ajout du stagiaire.");
    });
  });
});
