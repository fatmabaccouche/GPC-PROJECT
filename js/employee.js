const addEmployeeBtn = document.getElementById('addEmployeeBtn');
const modal = document.getElementById('modal');
const cancelBtn = document.getElementById('cancelBtn');
const employeeForm = document.getElementById('employeeForm');
const tbody = document.querySelector('#employeesTable tbody');
const filterInput = document.getElementById('filterInput');

// Ouvre le modal
addEmployeeBtn.addEventListener('click', () => {
  modal.classList.remove('hidden');
  employeeForm.reset();
  employeeForm.name.focus();
});

// Ferme le modal
cancelBtn.addEventListener('click', () => {
  modal.classList.add('hidden');
});

// Ajoute un employé au tableau
employeeForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const photoUrl = employeeForm.photoUrl.value.trim();
  const name = employeeForm.name.value.trim();
  const position = employeeForm.position.value.trim();
  const department = employeeForm.department.value.trim();
  const email = employeeForm.email.value.trim();
  const phone = employeeForm.phone.value.trim();

  if (!name || !position || !department || !email || !phone) {
    alert('Veuillez remplir tous les champs obligatoires.');
    return;
  }

  // Calculer ID auto-incrémenté
  const ids = Array.from(tbody.querySelectorAll('tr td:nth-child(2)')).map(td => Number(td.textContent));
  const newId = ids.length ? Math.max(...ids) + 1 : 1;

  const defaultAvatar = 'https://www.gravatar.com/avatar/?d=mp&f=y';

  const newRow = document.createElement('tr');
  newRow.innerHTML = `
    <td><img class="avatar" src="${photoUrl || defaultAvatar}" alt="Photo de ${name}" /></td>
    <td>${newId}</td>
    <td>${name}</td>
    <td>${position}</td>
    <td>${department}</td>
    <td>${email}</td>
    <td>${phone}</td>
  `;

  tbody.appendChild(newRow);
  modal.classList.add('hidden');
});

// Filtre en temps réel
filterInput.addEventListener('input', () => {
  const filterText = filterInput.value.toLowerCase();
  const rows = tbody.querySelectorAll('tr');

  rows.forEach(row => {
    const cellsText = Array.from(row.cells).map(cell => cell.textContent.toLowerCase());
    if (cellsText.some(text => text.includes(filterText))) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});

// Redirige vers fiche-employe.html au clic sur une ligne
tbody.querySelectorAll("tr").forEach(row => {
  row.style.cursor = "pointer";

  row.addEventListener("click", () => {
    const id = row.cells[1].textContent.trim(); // récupère l'ID
    window.location.href = `../html/fiche-employe.html?id=${id}`;
  });
});
