console.log('tes222t');
document.addEventListener("DOMContentLoaded", () => {
 console.log("test0");
  const modal = document.getElementById("modal");
  const addBtn = document.getElementById("addEmployeeBtn");
  const cancelBtn = document.getElementById("cancelBtn");
  const form = document.getElementById("employeeForm");

  addBtn.addEventListener("click", () =>
    {

      console.log("test");
      modal.classList.remove("hidden")

    } );
  cancelBtn.addEventListener("click", () => {
    modal.classList.add("hidden");
    form.reset();
  });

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

    console.log(data);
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
      console.error("Erreur : ", err);
      alert("Erreur réseau");
    });
  });
});
