document.addEventListener("DOMContentLoaded", () => {
  const filters = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".card");

  filters.forEach(btn => {
    btn.addEventListener("click", () => {
      filters.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      const filter = btn.dataset.filter;
      cards.forEach(card => {
        if (filter === "all" || card.dataset.status === filter) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });
  });

  
  // Gestion des modals avec les nouvelles classes
  document.getElementById("addAuditBtn").onclick = () =>
    document.getElementById("addModal").classList.remove("hidden");

  document.querySelectorAll(".close-modal").forEach(btn =>
    btn.onclick = () => {
      document.getElementById("addModal").classList.add("hidden");
      document.getElementById("editModal").classList.add("hidden");
    });

  // Fermer modal en cliquant sur l'overlay
  document.querySelectorAll(".modal-overlay").forEach(modal => {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.classList.add("hidden");
      }
    });
  });

  document.querySelectorAll(".edit-btn").forEach(btn =>
    btn.onclick = () => {
      fetch("../acceuil/modifier-audit.php?id=" + btn.dataset.id)
        .then(res => res.json())
        .then(data => {
          document.getElementById("edit-id").value = data.id;
          document.getElementById("edit-titre").value = data.titre;
          document.getElementById("edit-description").value = data.description;
          document.getElementById("edit-statut").value = data.statut;
          document.getElementById("edit-details").value = data.details;

          // Remplir les champs de date s'ils existent
          if (data.date_audit) {
            document.getElementById("edit-date-audit").value = data.date_audit;
          }
          if (data.date_echeance) {
            document.getElementById("edit-date-echeance").value = data.date_echeance;
          }

          document.getElementById("editModal").classList.remove("hidden");
        });
    });



  document.querySelectorAll(".delete-btn").forEach(btn =>
    btn.onclick = () => {
      if (confirm("Confirmer suppression ?")) {
        fetch("../acceuil/supprimer-audit.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "id=" + btn.dataset.id
        }).then(() => location.reload());
      }
    });
});

// Export Excel amélioré
function exportExcel() {
  // En-têtes du tableau
  const headers = ["Titre", "Description", "Statut", "Date"];
  const rows = [headers];

  // Récupération des données visibles (selon le filtre actuel)
  const visibleCards = document.querySelectorAll(".card:not([style*='display: none'])");

  if (visibleCards.length === 0) {
    alert("Aucun audit à exporter");
    return;
  }

  visibleCards.forEach(card => {
    const titre = card.querySelector("h3").textContent.trim();
    const desc = card.querySelector("p").textContent.trim();
    const statut = card.dataset.status;
    const date = new Date().toLocaleDateString('fr-FR'); // Date actuelle

    // Nettoyer les données pour éviter les problèmes CSV
    const cleanTitre = titre.replace(/[",\n\r]/g, ' ');
    const cleanDesc = desc.replace(/[",\n\r]/g, ' ');

    rows.push([cleanTitre, cleanDesc, statut, date]);
  });

  // Création du contenu CSV avec BOM UTF-8 pour Excel
  const BOM = '\uFEFF';
  const csvContent = BOM + rows.map(row =>
    row.map(cell => `"${cell}"`).join(';')
  ).join('\n');

  // Création et téléchargement du fichier
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement("a");
  const url = URL.createObjectURL(blob);

  link.setAttribute("href", url);
  link.setAttribute("download", `audits_${new Date().toISOString().split('T')[0]}.csv`);
  link.style.visibility = 'hidden';

  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);

  // Message de confirmation
  alert(`Export réussi ! ${visibleCards.length} audit(s) exporté(s).`);
}

// Export PDF amélioré
function exportPDF() {
  const visibleCards = document.querySelectorAll(".card:not([style*='display: none'])");

  if (visibleCards.length === 0) {
    alert("Aucun audit à exporter");
    return;
  }

  // Créer une nouvelle fenêtre pour l'impression
  const printWindow = window.open('', '_blank');

  // Contenu HTML pour le PDF
  let htmlContent = `
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <title>Rapport d'Audit RH</title>
      <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2563eb; padding-bottom: 10px; }
        .audit-item { margin-bottom: 25px; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; }
        .audit-title { font-size: 18px; font-weight: bold; color: #2563eb; margin-bottom: 10px; }
        .audit-status { display: inline-block; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-conforme { background-color: #dcfce7; color: #166534; }
        .status-non-conforme { background-color: #fee2e2; color: #991b1b; }
        .status-mixte { background-color: #fef3c7; color: #92400e; }
        .audit-description { margin: 10px 0; color: #4b5563; }
        .date { text-align: right; font-size: 12px; color: #6b7280; margin-top: 20px; }
      </style>
    </head>
    <body>
      <div class="header">
        <h1>Rapport d'Audit RH</h1>
        <p>Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}</p>
      </div>
  `;

  visibleCards.forEach((card, index) => {
    const titre = card.querySelector("h3").textContent.trim();
    const desc = card.querySelector("p").textContent.trim();
    const statut = card.dataset.status;

    htmlContent += `
      <div class="audit-item">
        <div class="audit-title">${index + 1}. ${titre}</div>
        <span class="audit-status status-${statut}">${statut.toUpperCase()}</span>
        <div class="audit-description">${desc}</div>
      </div>
    `;
  });

  htmlContent += `
      <div class="date">
        <p><strong>Total des audits :</strong> ${visibleCards.length}</p>
        <p>Document généré automatiquement par le système RH</p>
      </div>
    </body>
    </html>
  `;

  // Écrire le contenu et imprimer
  printWindow.document.write(htmlContent);
  printWindow.document.close();

  // Attendre que le contenu soit chargé puis imprimer
  printWindow.onload = function() {
    printWindow.print();
    printWindow.close();
  };
}
