document.addEventListener("DOMContentLoaded", () => {
  const editBtn = document.getElementById("editBtn");
  const saveBtn = document.getElementById("saveBtn");
  const profileImage = document.getElementById("profileImage");
  const photoInput = document.getElementById("photoInput");
  const form = document.getElementById("editForm");

  editBtn.addEventListener("click", () => {
    const isEditing = editBtn.textContent === "Annuler";
    const fields = document.querySelectorAll(".info-value, .employee-name, .employee-title");

    fields.forEach(el => {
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

  // Enregistrer les valeurs éditées dans les champs hidden
  saveBtn.addEventListener("click", () => {
    const editedSpans = document.querySelectorAll(".info-value, .employee-name, .employee-title");

    editedSpans.forEach(span => {
      const fieldName = span.getAttribute("data-name");
      const hiddenInput = form.querySelector(`input[name="${fieldName}"]`);
      if (hiddenInput) {
        hiddenInput.value = span.textContent.trim();
      }
    });

    form.submit();
  });
});
