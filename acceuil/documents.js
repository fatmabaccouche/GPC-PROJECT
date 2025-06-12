document.addEventListener("DOMContentLoaded", () => {
  const documents = [
    { title: "Procédure de Recrutement", type: "pdf", date: "2024-01-15" },
    { title: "Charte RH", type: "word", date: "2024-03-01" },
    { title: "Suivi des Stagiaires", type: "excel", date: "2024-04-10" },
    { title: "Politique Télétravail", type: "pdf", date: "2024-02-20" },
    { title: "Plan de Formation", type: "word", date: "2024-05-05" },
  ];

  const icons = {
    pdf: "📄",
    word: "📝",
    excel: "📊",
  };

  const grid = document.getElementById("documentsGrid");

  function renderDocuments(filter = "all", search = "") {
    grid.innerHTML = "";
    const filtered = documents.filter(doc =>
      (filter === "all" || doc.type === filter) &&
      doc.title.toLowerCase().includes(search.toLowerCase())
    );

    filtered.forEach(doc => {
      const card = document.createElement("div");
      card.className = "document-card";
      card.innerHTML = `
        <div class="document-icon">${icons[doc.type]}</div>
        <div class="document-title">${doc.title}</div>
        <div class="document-meta">Type: ${doc.type.toUpperCase()} • Date: ${doc.date}</div>
      `;
      grid.appendChild(card);
    });
  }

  renderDocuments();

  // Recherche
  document.getElementById("searchInput").addEventListener("input", e => {
    const searchValue = e.target.value;
    const activeType = document.querySelector(".filter-btn.active").dataset.type;
    renderDocuments(activeType, searchValue);
  });

  // Filtres
  document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      const type = btn.dataset.type;
      const searchValue = document.getElementById("searchInput").value;
      renderDocuments(type, searchValue);
    });
  });
});
