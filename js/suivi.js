    function toggleMenu(button) {
      const menu = button.nextElementSibling;
      document.querySelectorAll(".action-menu-content").forEach(el => {
        if (el !== menu) el.parentElement.classList.remove("show");
      });
      button.parentElement.classList.toggle("show");
    }

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".action-menu")) {
        document.querySelectorAll(".action-menu").forEach(menu => menu.classList.remove("show"));
      }
    });

    const modal = document.getElementById("modal");
    const form = document.getElementById("stagiaireForm");
    const addBtn = document.getElementById("addStagiaireBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const modalTitle = document.getElementById("modalTitle");
    const submitBtn = document.getElementById("submitBtn");

    // Ouvrir modal ajout
    addBtn.addEventListener("click", () => {
      modalTitle.textContent = "Ajouter un stagiaire";
      submitBtn.textContent = "Ajouter";
      form.reset();
      document.getElementById("stagiaireId").value = "";
      document.getElementById("existingCv").value = "";
      modal.classList.remove("hidden");
    });

    // Fermer modal
    cancelBtn.addEventListener("click", () => {
      modal.classList.add("hidden");
      form.reset();
    });

    // Supprimer stagiaire
    document.querySelectorAll(".supprimer-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const id = btn.getAttribute("data-id");
        if (confirm("Supprimer ce stagiaire ?")) {
          fetch(`../php/supprimer-stagiaire.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                alert("Stagiaire supprimé.");
                location.reload();
              } else {
                alert("Erreur : " + data.message);
              }
            })
            .catch(() => alert("Erreur réseau lors de la suppression."));
        }
      });
    });

    // Ouvrir modal modification
    document.querySelectorAll(".modifier-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const id = btn.getAttribute("data-id");
        fetch(`../php/modifier-stagiaire.php?id=${id}`)
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              const stagiaire = data.stagiaire;
              modalTitle.textContent = "Modifier le stagiaire";
              submitBtn.textContent = "Modifier";
              document.getElementById("stagiaireId").value = stagiaire.id;
              document.getElementById("nom").value = stagiaire.nom;
              document.getElementById("email").value = stagiaire.email;
              document.getElementById("departement").value = stagiaire.departement;
              document.getElementById("encadrant").value = stagiaire.encadrant;
              document.getElementById("date_debut").value = stagiaire.date_debut;
              document.getElementById("date_fin").value = stagiaire.date_fin;
              document.getElementById("existingCv").value = stagiaire.cv_url ?? "";
              document.getElementById("cv").value = "";
              modal.classList.remove("hidden");
            } else {
              alert("Erreur : " + data.message);
            }
          })
          .catch(() => alert("Erreur réseau lors de la récupération du stagiaire."));
      });
    });

    // Gestion submit (ajout ou modification)
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const isUpdate = !!formData.get("id");

      let url = isUpdate ? "../php/modifier-stagiaire.php" : "../php/ajouterstagiaire.php";

      fetch(url, {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert(isUpdate ? "Stagiaire modifié avec succès !" : "Stagiaire ajouté avec succès !");
          location.reload();
        } else {
          alert("Erreur : " + data.message);
        }
      })
      .catch(() => {
        alert("Erreur réseau lors de l'envoi du formulaire.");
      });
    });