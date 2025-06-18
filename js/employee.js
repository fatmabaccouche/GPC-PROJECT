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
    };

    console.log("Données envoyées :", data);

    fetch("../php/ajouteremployee.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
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

  // ➕ Ligne cliquable vers la fiche employé
  document.querySelectorAll(".employee-row").forEach(row => {
    row.addEventListener("click", () => {
      const id = row.dataset.id;

      window.location.href =  `../html/fiche-employe.php?id=${id} ` ;
    });
  });
});
      window.location.href = `../html/fiche-employe.php?id=${id}`;
    });
  });
});
