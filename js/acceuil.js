document.addEventListener('DOMContentLoaded', () => {
  const avatar = document.getElementById('avatar');
  const editBtn = document.getElementById('editBtn');
  const deleteBtn = document.getElementById('deleteBtn');
  let editing = false;

  // Avatar image upload
  avatar.addEventListener('click', () => {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = (e) => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = () => {
          avatar.style.background = `url(${reader.result}) center/cover`;
          avatar.textContent = '';
        };
        reader.readAsDataURL(file);
      }
    };
    input.click();
  });

  // Toggle edit mode
  editBtn.addEventListener('click', () => {
    const fields = document.querySelectorAll('[data-key]');
    if (!editing) {
      fields.forEach(span => {
        const input = document.createElement('input');
        input.value = span.textContent;
        input.className = 'editable';
        input.setAttribute('data-key', span.getAttribute('data-key'));
        span.replaceWith(input);
      });
      editBtn.textContent = 'Enregistrer';
      editing = true;
    } else {
      fields.forEach(input => {
        const span = document.createElement('span');
        span.className = 'readonly';
        span.setAttribute('data-key', input.getAttribute('data-key'));
        span.textContent = input.value;
        input.replaceWith(span);
      });
      editBtn.textContent = 'Modifier';
      editing = false;
    }
  });

  // Suppression simulée
  deleteBtn.addEventListener('click', () => {
    if (confirm("Êtes-vous sûr de vouloir supprimer cet employé ?")) {
      alert("Employé supprimé !");
      // Redirection possible ici
    }
  });

  // Initiales dynamiques
  const name = document.getElementById('nom').textContent.trim();
  const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
  avatar.textContent = initials;
});
