// Création des graphiques avec Chart.js

const ctxDept = document.getElementById('deptChart').getContext('2d');
const deptChart = new Chart(ctxDept, {
  type: 'doughnut',
  data: {
    labels: ['RH', 'Marketing', 'IT', 'Finance', 'Production'],
    datasets: [{
      label: 'Nombre d\'employés',
      data: [12, 19, 7, 15, 10],
      backgroundColor: [
        '#007bff',
        '#28a745',
        '#ffc107',
        '#dc3545',
        '#6f42c1'
      ]
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'right'
      }
    }
  }
});

const ctxAbs = document.getElementById('absChart').getContext('2d');
const absChart = new Chart(ctxAbs, {
  type: 'line',
  data: {
    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
    datasets: [{
      label: 'Taux d\'absentéisme (%)',
      data: [4, 3.5, 5, 4.2, 3.8, 4.1],
      borderColor: '#dc3545',
      backgroundColor: 'rgba(220, 53, 69, 0.2)',
      fill: true,
      tension: 0.3,
      pointRadius: 5
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        max: 10
      }
    }
  }
});


// Export PDF avec html2canvas + jsPDF
const { jsPDF } = window.jspdf;

document.getElementById('exportPdfBtn').addEventListener('click', async () => {
  const pdf = new jsPDF('p', 'pt', 'a4');
  const margin = 20;
  let yOffset = margin;

  // Sélectionner tous les canvas
  const charts = document.querySelectorAll('canvas');

  for (let i = 0; i < charts.length; i++) {
    const canvas = charts[i];
    const imgData = canvas.toDataURL('image/png', 1.0);

    // Largeur et hauteur dans PDF
    const pdfWidth = pdf.internal.pageSize.getWidth() - margin * 2;
    const pdfHeight = (canvas.height / canvas.width) * pdfWidth;

    // Nouvelle page si dépassement
    if (yOffset + pdfHeight > pdf.internal.pageSize.getHeight() - margin) {
      pdf.addPage();
      yOffset = margin;
    }

    // Titre du graphique (h2 avant canvas)
    const title = canvas.previousElementSibling?.textContent || `Graphique ${i + 1}`;
    pdf.setFontSize(14);
    pdf.setTextColor(40, 40, 40);
    pdf.text(title, margin, yOffset + 15);

    // Ajouter image
    pdf.addImage(imgData, 'PNG', margin, yOffset + 25, pdfWidth, pdfHeight);

    yOffset += pdfHeight + 50;
  }

  pdf.save('Rapports_RH.pdf');
});
ajouterNotification(
  "Nouveau rapport généré",
  "Le rapport mensuel des effectifs est disponible."
);

