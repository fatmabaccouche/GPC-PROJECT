document.addEventListener("DOMContentLoaded", () => {
  const editBtn = document.getElementById("editBtn");

  editBtn.addEventListener("click", () => {
    const elements = document.querySelectorAll(".info-value, .employee-name, .employee-title");
    const isEditable = editBtn.textContent === "Annuler";

    elements.forEach(el => {
      el.setAttribute("contenteditable", !isEditable);
      if (!isEditable) {
        el.classList.add("editable");
      } else {
        el.classList.remove("editable");
      }
    });

    editBtn.textContent = isEditable ? "Modifier" : "Annuler";
  });

  // Avatar image update
  document.getElementById("profileUpload").addEventListener("change", function (e) {
    const file = e.target.files[0];
    const reader = new FileReader();
    reader.onload = function () {
      const img = document.getElementById("profileImage");
      img.style.backgroundImage = `url(${reader.result})`;
      img.textContent = "";
    };
    if (file) {
      reader.readAsDataURL(file);
    }
  });
});
