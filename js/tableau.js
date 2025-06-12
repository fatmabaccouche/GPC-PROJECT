// Graphe 1 : Formations par secteur
new Chart(document.getElementById("chartFormations"), {
  type: "bar",
  data: {
    labels: ["Tech", "RH", "Gestion", "Communication", "Informatique"],
    datasets: [{
      label: "Formations",
      data: [10, 4, 7, 3, 6],
      backgroundColor: "#2d79f3"
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: "Formations par secteur"
      }
    }
  }
});

// Graphe 2 : Durée moyenne des stages
new Chart(document.getElementById("chartDuree"), {
  type: "line",
  data: {
    labels: ["Jan", "Fév", "Mars", "Avr", "Mai", "Juin"],
    datasets: [{
      label: "Durée moyenne (mois)",
      data: [2, 3, 1.5, 2.5, 3, 2.8],
      borderColor: "#27ae60",
      backgroundColor: "rgba(39,174,96,0.1)",
      tension: 0.3,
      fill: true
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: "Durée moyenne des stages"
      }
    }
  }
});

// Graphe 3 : Taux d'encadrement
new Chart(document.getElementById("chartEncadrement"), {
  type: "doughnut",
  data: {
    labels: ["Encadrés", "Non encadrés"],
    datasets: [{
      label: "Taux d'encadrement",
      data: [85, 15],
      backgroundColor: ["#2980b9", "#bdc3c7"]
    }]
  },
  options: {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: "Taux d'encadrement"
      }
    }
  }
});

// Export PDF
function exportPDF() {
  const container = document.getElementById('exportZone');
  html2canvas(container).then(canvas => {
    const imgData = canvas.toDataURL('image/png');
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const pdfWidth = pdf.internal.pageSize.getWidth();
    const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
    pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
    pdf.save('rapport_stagiaires.pdf');
  });
}
