// Fonction pour afficher/masquer le menu d'actions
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

  // Affichage du formulaire
  addBtn.addEventListener("click", () => {
    modal.classList.remove("hidden");
  });

  cancelBtn.addEventListener("click", () => {
    modal.classList.add("hidden");
    form.reset();
  });

  // Envoi du formulaire via fetch
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const data = {
      photo: form.photoUrl.value.trim(),
      name: form.name.value.trim(),
      position: form.position.value.trim(),
      department: form.department.value.trim(),
      email: form.email.value.trim(),
      phone: form.phone.value.trim(),
      employmentStatus: form.employmentStatus.value,
      // Nouveaux champs
      sexe: form.sexe.value,
      dateNaissance: form.dateNaissance.value,
      cin: form.cin.value.trim(),
      nationalite: form.nationalite.value.trim(),
      dateRecrutement: form.dateRecrutement.value,
      typeContrat: form.typeContrat.value,
      historiquePostes: form.historiquePostes.value.trim()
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

  // Gestion des clics sur les cellules de la ligne
  console.log("🔍 Recherche des éléments .employee-row");
  const employeeRows = document.querySelectorAll(".employee-row");
  console.log("📊 Nombre d'éléments trouvés:", employeeRows.length);

  employeeRows.forEach((cell, index) => {
    console.log(`📋 Ajout d'événement sur la cellule ${index + 1}, ID:`, cell.dataset.id);
    cell.addEventListener("click", function() {
      const id = this.dataset.id;
      console.log("🖱️ Clic sur l'employé ID:", id);
      console.log("🔗 Redirection vers:", `../html/fiche-employe.php?id=${id}`);
      window.location.href = `../html/fiche-employe.php?id=${id}`;
    });
  });

  // Gestion du changement de statut
  document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
      const employeeId = this.dataset.id;
      const newStatus = this.value;
      const row = document.getElementById(`employee-row-${employeeId}`);
      
      console.log('Changement de statut:', employeeId, newStatus); // Log de débogage
      
      fetch('../php/update_status.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          id: employeeId,
          status: newStatus
        })
      })
      .then(response => {
        console.log('Réponse brute:', response); // Log de débogage
        return response.json();
      })
      .then(data => {
        console.log('Données reçues:', data); // Log de débogage
        
        if (data.success) {
          console.log('Statut mis à jour avec succès');
          
          // Mettre à jour l'apparence de la ligne
          if (newStatus === 'A quitté') {
            row.classList.add('employee-left');
          } else {
            row.classList.remove('employee-left');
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

  // Gestion des actions de modification
  document.querySelectorAll('.edit-action').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const id = this.getAttribute('data-id');
      window.location.href = `../html/fiche-employe.php?id=${id}`;
    });
  });

  // Gestion des actions de suppression
  document.querySelectorAll('.delete-action').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const id = this.getAttribute('data-id');
      
      if (confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')) {
        fetch('../php/supprimer-employe.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `id=${id}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Employé supprimé avec succès');
            // Supprimer la ligne du tableau
            document.getElementById(`employee-row-${id}`).remove();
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


