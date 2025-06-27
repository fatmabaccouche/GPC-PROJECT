function toggleActionMenu(button) {
  const menu = button.parentElement;
  menu.classList.toggle('show');

  // Fermer les autres menus ouverts
  document.querySelectorAll('.action-menu.show').forEach(openMenu => {
    if (openMenu !== menu) {
      openMenu.classList.remove('show');
    }
  });

  // Fermer le menu si on clique ailleurs
  document.addEventListener('click', function closeMenu(e) {
    if (!menu.contains(e.target)) {
      menu.classList.remove('show');
      document.removeEventListener('click', closeMenu);
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  console.log("JS chargé");

  const modal = document.getElementById("modal");
  const addBtn = document.getElementById("addEmployeeBtn");
  const cancelBtn = document.getElementById("cancelBtn");
  const form = document.getElementById("employeeForm");

  if (addBtn) {
    addBtn.addEventListener("click", () => {
      if (modal) modal.classList.remove("hidden");
    });
  } else {
    console.warn("Bouton #addEmployeeBtn non trouvé dans le DOM");
  }

  if (cancelBtn) {
    cancelBtn.addEventListener("click", () => {
      if (modal) modal.classList.add("hidden");
      if (form) form.reset();
    });
  } else {
    console.warn("Bouton #cancelBtn non trouvé dans le DOM");
  }

  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const data = {
        photo: form.photoUrl?.value.trim() || "",
        name: form.name?.value.trim() || "",
        position: form.position?.value.trim() || "",
        department: form.department?.value.trim() || "",
        email: form.email?.value.trim() || "",
        phone: form.phone?.value.trim() || "",
        employmentStatus: form.employmentStatus?.value || "",
        sexe: form.sexe?.value || "",
        dateNaissance: form.dateNaissance?.value || "",
        cin: form.cin?.value.trim() || "",
        nationalite: form.nationalite?.value.trim() || "",
        dateRecrutement: form.dateRecrutement?.value || "",
        typeContrat: form.typeContrat?.value || "",
        historiquePostes: form.historiquePostes?.value.trim() || ""
      };

      console.log("Données envoyées :", data);

      fetch("../php/ajouteremployee.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      })
        .then(res => res.json())
        .then(res => {
          console.log("Réponse du serveur :", res);
          if (res.success) {
            alert("Employé ajouté !");
            location.reload();
          } else {
            alert("Erreur : " + res.message);
          }
        })
        .catch(err => {
          console.error("Erreur réseau :", err);
          alert("Erreur réseau");
        });
    });
  } else {
    console.warn("Formulaire #employeeForm non trouvé dans le DOM");
  }

  // Gestion des clics sur les lignes d'employés
  document.querySelectorAll(".employee-row").forEach(row => {
    row.addEventListener("click", function (e) {
      const isClickInsideAction =
        e.target.closest(".action-menu") ||
        e.target.closest(".action-menu-content") ||
        e.target.closest(".action-btn") ||
        e.target.closest(".edit-action") ||
        e.target.closest(".delete-action") ||
        e.target.closest(".status-select") ||
        e.target.closest(".actions-cell");

      if (isClickInsideAction) return;

      const id = this.dataset.id;
      if (id) {
        window.location.href = `../html/fiche-employe.php?id=${id}`;
      }
    });
  });

  // Gestion des changements de statut
  document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function () {
      const employeeId = this.dataset.id;
      const newStatus = this.value;
      const row = document.getElementById(`employee-row-${employeeId}`);

      console.log('Changement de statut:', employeeId, newStatus);

      fetch('../php/update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: employeeId, status: newStatus })
      })
        .then(response => response.json())
        .then(data => {
          console.log('Données reçues:', data);

          if (data.success) {
            if (newStatus === 'A quitté') {
              row?.classList.add('employee-left');
            } else {
              row?.classList.remove('employee-left');
            }
          } else {
            alert('Erreur lors de la mise à jour du statut: ' + (data.message || 'Erreur inconnue'));
            this.value = this.value === 'Actif' ? 'A quitté' : 'Actif';
          }
        })
        .catch(error => {
          console.error('Erreur:', error);
          alert('Erreur réseau lors de la mise à jour');
          this.value = this.value === 'Actif' ? 'A quitté' : 'Actif';
        });
    });
  });

  // Gestion des actions d'édition
  document.querySelectorAll('.edit-action').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const id = this.getAttribute('data-id');
      window.location.href = `../html/fiche-employe.php?id=${id}`;
    });
  });

  // Gestion des actions de suppression
  document.querySelectorAll('.delete-action').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const id = this.getAttribute('data-id');

      if (confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')) {
        fetch('../php/supprimer-employe.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `id=${id}`
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert('Employé supprimé avec succès');
              document.getElementById(`employee-row-${id}`)?.remove();
            } else {
              alert('Erreur lors de la suppression : ' + data.message);
            }
          })
          .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la suppression');
          });
      }
    });
  });
});
