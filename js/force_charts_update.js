// Script pour forcer la mise à jour des graphiques
// À exécuter dans la console de la page rapports.php

console.log("=== Forçage de la mise à jour des graphiques ===");

// Fonction pour forcer la mise à jour du graphique des âges
async function forceUpdateAgeChart() {
    console.log("Forçage du graphique des âges...");
    
    try {
        const response = await fetch('/gpcrh/php/get_age_distribution.php');
        const data = await response.json();
        
        console.log("Données âges reçues:", data);
        
        if (data.success && typeof ageChart !== 'undefined' && ageChart) {
            const distribution = data.age_distribution;
            const newData = [
                distribution['<25'] || 0,
                distribution['25-30'] || 0,
                distribution['30-40'] || 0,
                distribution['40-50'] || 0,
                distribution['>50'] || 0
            ];
            
            ageChart.data.datasets[0].data = newData;
            ageChart.update();
            console.log("✓ Graphique des âges mis à jour:", newData);
            return true;
        } else {
            console.error("✗ Erreur ou graphique non trouvé");
            return false;
        }
    } catch (error) {
        console.error("✗ Erreur:", error);
        return false;
    }
}

// Fonction pour forcer la mise à jour du graphique de recrutement
async function forceUpdateRecruitmentChart() {
    console.log("Forçage du graphique de recrutement...");
    
    try {
        const currentYear = new Date().getFullYear();
        const response = await fetch(`/gpcrh/php/get_recruitment_delay_by_month.php?year=${currentYear}`);
        const data = await response.json();
        
        console.log("Données recrutement reçues:", data);
        
        if (data.success && typeof recruitmentChart !== 'undefined' && recruitmentChart) {
            recruitmentChart.data.labels = data.months;
            recruitmentChart.data.datasets[0].data = data.delays;
            recruitmentChart.update();
            console.log("✓ Graphique de recrutement mis à jour:", data.delays);
            return true;
        } else {
            console.error("✗ Erreur ou graphique non trouvé");
            return false;
        }
    } catch (error) {
        console.error("✗ Erreur:", error);
        return false;
    }
}

// Fonction principale pour forcer tous les graphiques
async function forceUpdateAllCharts() {
    console.log("=== Forçage de tous les graphiques ===");
    
    const ageResult = await forceUpdateAgeChart();
    const recruitmentResult = await forceUpdateRecruitmentChart();
    
    console.log("=== Résultats ===");
    console.log(`Graphique des âges: ${ageResult ? '✓ OK' : '✗ Échec'}`);
    console.log(`Graphique de recrutement: ${recruitmentResult ? '✓ OK' : '✗ Échec'}`);
    
    if (ageResult && recruitmentResult) {
        console.log("🎉 Tous les graphiques ont été mis à jour avec succès!");
    } else {
        console.log("⚠️ Certains graphiques n'ont pas pu être mis à jour");
    }
}

// Exécuter automatiquement
forceUpdateAllCharts();

// Exposer les fonctions pour utilisation manuelle
window.forceUpdateAgeChart = forceUpdateAgeChart;
window.forceUpdateRecruitmentChart = forceUpdateRecruitmentChart;
window.forceUpdateAllCharts = forceUpdateAllCharts;

console.log("Fonctions disponibles:");
console.log("- forceUpdateAgeChart()");
console.log("- forceUpdateRecruitmentChart()");
console.log("- forceUpdateAllCharts()");
