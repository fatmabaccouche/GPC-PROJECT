document.addEventListener("DOMContentLoaded", () => {
  const editBtn = document.getElementById("editBtn");
  const saveBtn = document.getElementById("saveBtn");
  const profileImage = document.getElementById("profileImage");
  const photoInput = document.getElementById("photoInput");

  editBtn.addEventListener("click", () => {
    const isEditing = editBtn.textContent === "Annuler";
    const contentFields = document.querySelectorAll(".info-value, .employee-name, .employee-title");

    contentFields.forEach(el => {
      el.setAttribute("contenteditable", !isEditing);
      el.classList.toggle("editable", !isEditing);
    });

    profileImage.style.pointerEvents = !isEditing ? "auto" : "none";
    saveBtn.style.display = !isEditing ? "inline-block" : "none";
    editBtn.textContent = isEditing ? "Modifier" : "Annuler";
  });

  profileImage.addEventListener("click", () => {
    if (profileImage.style.pointerEvents !== "none") {
      photoInput.click();
    }
  });

  photoInput.addEventListener("change", function () {
    const file = this.files[0];
    if (file && file.type.startsWith("image/")) {
      const reader = new FileReader();
      reader.onload = function (e) {
        profileImage.style.backgroundImage = `url('${e.target.result}')`;
        profileImage.textContent = '';
      };
      reader.readAsDataURL(file);
    }
  });
});
