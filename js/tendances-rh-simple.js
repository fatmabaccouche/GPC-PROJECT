// Variables globales
let currentInspiration = 0;
let allArticles = [];
let displayedArticles = 3;
let showingAll = false;

// Articles de fallback spécifiques aux responsables RH
const fallbackArticles = [
  {
    title: "Stratégie RH 2024 : priorités des directeurs RH",
    description: "Les responsables RH redéfinissent leurs priorités : transformation digitale, gestion des talents et culture d'entreprise.",
    date: "2024-12-15",
    source: "HR Leadership",
    link: "https://www.hrbartender.com/"
  },
  {
    title: "Budget RH : optimisation et ROI pour les DRH",
    description: "Comment les directeurs RH maximisent l'impact de leur budget avec des indicateurs de performance clés.",
    date: "2024-12-14",
    source: "HR Finance",
    link: "https://www.hrdive.com/"
  },
  {
    title: "Leadership RH : compétences essentielles du responsable moderne",
    description: "Les compétences indispensables pour les responsables RH : vision stratégique, agilité et intelligence émotionnelle.",
    date: "2024-12-13",
    source: "HR Management",
    link: "https://www.shrm.org/"
  }
];

// === Chargement des articles ===
async function loadArticles() {
  const container = document.getElementById('articlesContainer');
  const loading = document.getElementById('articlesLoading');

  try {
    const response = await fetch('../api/get_articles.php');
    const result = await response.json();

    if (result.success && result.data.length > 0) {
      allArticles = result.data;
    } else {
      allArticles = fallbackArticles;
    }
  } catch (error) {
    allArticles = fallbackArticles;
  }

  if (loading) loading.style.display = 'none';
  displayArticles();
}

// === Affichage des articles ===
function displayArticles() {
  const container = document.getElementById('articlesContainer');
  if (!container) return;

  container.innerHTML = '';

  // Afficher seulement 1 article initialement pour minimiser l'espace
  const articlesToShow = showingAll ? allArticles : allArticles.slice(0, 1);

  articlesToShow.forEach((article, index) => {
    const articleDiv = document.createElement('div');
    articleDiv.className = 'article-item-compact';

    articleDiv.innerHTML = `
      <div class="article-compact-content">
        <div class="article-meta-compact">
          <span class="article-source-compact">${article.source || 'Source inconnue'}</span>
          <span class="article-date-compact">${formatDate(article.date)}</span>
        </div>
        <h4 class="article-title-compact">${article.title}</h4>
        <p class="article-description-compact">${truncateText(article.description || '', 80)}</p>
        <div class="article-actions-compact">
          ${article.link ?
            `<a href="${article.link}" target="_blank" rel="noopener noreferrer" class="btn-read-compact">Lire l'article →</a>` :
            `<span class="btn-disabled-compact">Lien non disponible</span>`
          }
        </div>
      </div>
    `;

    container.appendChild(articleDiv);
  });

  // Ajouter le bouton "Voir plus" si il y a plus de 1 article
  if (allArticles.length > 1) {
    const toggleDiv = document.createElement('div');
    toggleDiv.className = 'articles-toggle';
    toggleDiv.innerHTML = `
      <button class="btn-toggle-articles" onclick="toggleArticles()">
        ${showingAll ? 'Voir moins' : `Voir plus (${allArticles.length - 1} autres)`}
      </button>
    `;
    container.appendChild(toggleDiv);
  }

  console.log('✅ Articles affichés (mode compact)');
}

function toggleArticles() {
  showingAll = !showingAll;
  displayArticles();
}



// === Utils ===
function formatDate(dateString) {
  const date = new Date(dateString);
  return isNaN(date) ? 'Date inconnue' : date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
}

function truncateText(text, maxLength) {
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
}

// === Chargement des mises à jour juridiques ===
let allLegalUpdates = [];

async function loadMisesAJourJuridiques() {
  const container = document.querySelector('.legal-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_mises_a_jour_juridiques.php');
    const result = await response.json();

    if (result.success && result.data.length > 0) {
      allLegalUpdates = result.data;
      displayLegalUpdates();
    } else {
      container.innerHTML = '<p>Aucune mise à jour juridique disponible.</p>';
    }
  } catch (error) {
    container.innerHTML = '<p>Erreur lors du chargement des mises à jour juridiques.</p>';
  }
}

function displayLegalUpdates() {
  const container = document.querySelector('.legal-container');
  if (!container || !allLegalUpdates) return;

  container.innerHTML = '';

  allLegalUpdates.forEach((update, index) => {
    const updateDiv = document.createElement('div');
    updateDiv.className = `legal-item ${update.urgence ? 'urgent' : ''}`;

    updateDiv.innerHTML = `
      <div class="legal-date">${update.date_maj}</div>
      <div class="legal-content">
        <h3>${update.titre}</h3>
        <p>${truncateText(update.description || '', 100)}</p>
        <div class="legal-actions">
          <button class="btn-details-legal">Voir détails</button>
          <div class="legal-source">Source: ${update.source}</div>
        </div>
      </div>
    `;

    // Ajouter l'event listener pour le bouton "Voir détails"
    const detailBtn = updateDiv.querySelector('.btn-details-legal');
    detailBtn.addEventListener('click', function() {
      showLegalDetails(index);
    });

    container.appendChild(updateDiv);
  });
}

// === Modal pour les détails juridiques ===
function showLegalDetails(index) {
  console.log('🔍 showLegalDetails appelée avec index:', index);

  const update = allLegalUpdates[index];
  if (!update) {
    console.error('❌ Mise à jour juridique non trouvée à l\'index:', index);
    alert('Mise à jour juridique non trouvée!');
    return;
  }

  const modal = document.createElement('div');
  modal.className = 'legal-modal';
  modal.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
  `;

  modal.innerHTML = `
    <div class="modal-overlay" onclick="closeLegalModal()" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
    <div class="modal-content" style="
      background: white;
      padding: 25px;
      border-radius: 10px;
      max-width: 700px;
      width: 90%;
      max-height: 80vh;
      overflow-y: auto;
      position: relative;
      z-index: 1001;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    ">
      <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <div style="display: flex; align-items: center; gap: 10px;">
          <span style="background: ${update.urgence ? '#dc3545' : '#244e92'}; color: white; padding: 5px 12px; border-radius: 5px; font-size: 12px; font-weight: 600;">
            ${update.urgence ? '🚨 URGENT' : '📋 INFO'}
          </span>
          <span style="color: #666; font-size: 14px;">${update.date_maj}</span>
        </div>
        <button onclick="closeLegalModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666; padding: 5px;">&times;</button>
      </div>

      <h2 style="margin: 0 0 20px 0; color: #333; font-size: 24px; line-height: 1.3;">${update.titre}</h2>

      <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <p style="margin: 0; line-height: 1.6; color: #555; font-size: 16px;">${update.description}</p>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee;">
        <div style="color: #666; font-size: 14px;">
          <strong>Source:</strong> ${update.source}
        </div>
        <div style="display: flex; gap: 10px;">
          ${update.url_info ? `
            <a href="${update.url_info}" target="_blank" rel="noopener noreferrer" style="
              background: #28a745;
              color: white;
              padding: 10px 20px;
              border: none;
              border-radius: 5px;
              text-decoration: none;
              font-weight: 600;
              display: inline-block;
            ">📖 Consulter la loi</a>
          ` : ''}
          <button onclick="closeLegalModal()" style="
            background: #244e92;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
          ">Fermer</button>
        </div>
      </div>
    </div>
  `;

  document.body.appendChild(modal);
  console.log('✅ Modal juridique ajoutée au DOM');
}

// === Fermer Modal juridique ===
function closeLegalModal() {
  const modal = document.querySelector('.legal-modal');
  if (modal) {
    modal.remove();
    console.log('✅ Modal juridique fermée');
  }
}

// === Chargement des tendances ===
async function loadTendances() {
  const container = document.querySelector('.trends-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_tendances.php');
    const result = await response.json();

    if (result.success && result.data.length > 0) {
      const trendsHTML = result.data.map(trend => `
        <div class="trend-item ${trend.statut}">
          <div class="trend-badge">${trend.badge}</div>
          <h3>${trend.titre}</h3>
          <p>${trend.description}</p>
          <div class="trend-stats">
            <span class="stat">${trend.evolution}</span>
            <span class="stat">${trend.impact}</span>
          </div>
        </div>
      `).join('');

      container.innerHTML = trendsHTML;
    } else {
      container.innerHTML = '<p>Aucune tendance disponible.</p>';
    }
  } catch (error) {
    container.innerHTML = '<p>Erreur lors du chargement des tendances.</p>';
  }
}

// === Gestion de l'inspiration ===
const inspirations = [
  {
    text: "85% des emplois de 2030 n'existent pas encore aujourd'hui",
    source: "World Economic Forum"
  },
  {
    text: "Les entreprises avec des employés engagés sont 23% plus rentables",
    source: "Gallup State of the Workplace"
  },
  {
    text: "78% des RH considèrent l'IA comme prioritaire pour 2025",
    source: "Deloitte Human Capital Trends"
  }
];

function initializeInspiration() {
  const textElement = document.getElementById('inspirationText');
  const sourceElement = document.getElementById('inspirationSource');

  if (textElement && sourceElement) {
    const inspiration = inspirations[currentInspiration];
    textElement.textContent = `"${inspiration.text}"`;
    sourceElement.textContent = `- ${inspiration.source}`;
  }
}

function changeInspiration() {
  currentInspiration = (currentInspiration + 1) % inspirations.length;
  initializeInspiration();
}

// === Mise à jour du temps ===
function updateLastUpdateTime() {
  const lastUpdateElement = document.getElementById('lastUpdate');
  if (lastUpdateElement) {
    const now = new Date();
    const timeString = now.toLocaleDateString('fr-FR', {
      day: 'numeric',
      month: 'long',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
    lastUpdateElement.textContent = `Dernière mise à jour: ${timeString}`;
  }
}

// === Fonction de mise à jour forcée ===
function forceUpdate() {
  loadArticles();
  loadMisesAJourJuridiques();
  loadTendances();
  updateLastUpdateTime();
}

// === Initialisation ===
document.addEventListener('DOMContentLoaded', () => {
  console.log('🚀 Tendances RH chargée');
  loadArticles();
  loadMisesAJourJuridiques();
  loadTendances();
  initializeInspiration();
  updateLastUpdateTime();

  // Changer l'inspiration toutes les 10 secondes
  setInterval(changeInspiration, 10000);
});

// Exposer les fonctions globalement
window.forceUpdate = forceUpdate;
window.changeInspiration = changeInspiration;
window.showLegalDetails = showLegalDetails;
window.closeLegalModal = closeLegalModal;
window.toggleArticles = toggleArticles;
