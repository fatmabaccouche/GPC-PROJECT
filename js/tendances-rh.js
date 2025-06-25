// === Tendances RH - Version avec flux RSS ===

// Variables globales
let allArticles = [];
let displayedArticles = 3;
let showingAll = false;

// === Chargement des articles (depuis RSS via PHP) ===
async function loadArticles() {
  const container = document.getElementById('articlesContainer');
  const loading = document.getElementById('articlesLoading');
  if (loading) loading.style.display = 'block';

  try {
    const response = await fetch('../api/get_articles.php');
    const data = await response.json();
    if (data.success) {
      allArticles = data.articles;
      displayArticles();
    } else {
      console.error('Erreur lors du chargement des articles RSS');
    }
  } catch (error) {
    console.error('Erreur de connexion à get_articles.php', error);
  }

  if (loading) loading.style.display = 'none';
}

function displayArticles() {
  const container = document.getElementById('articlesContainer');
  if (!container) return;

  const articlesToShow = showingAll ? allArticles : allArticles.slice(0, displayedArticles);

  const html = articlesToShow.map((article, index) => `
    <div class="article-item">
      <div class="article-source">${article.source}</div>
      <div class="article-title" onclick="showArticleDetails(${index})">
        ${article.title}
      </div>
      <div class="article-excerpt">${article.description}</div>
      <div class="article-meta">
        <span class="article-date">${formatDate(article.date)}</span>
        <a href="${article.link}" target="_blank">Voir l'article</a>
      </div>
    </div>
  `).join('');

  container.innerHTML = html + getToggleButton();
}

function getToggleButton() {
  if (!showingAll && allArticles.length > displayedArticles) {
    return `<button onclick="toggleArticles()">Voir plus d'articles</button>`;
  }
  if (showingAll) {
    return `<button onclick="toggleArticles()">Voir moins</button>`;
  }
  return '';
}

function toggleArticles() {
  showingAll = !showingAll;
  displayArticles();
}

function showArticleDetails(index) {
  const article = allArticles[index];
  alert(`Titre : ${article.title}\nSource : ${article.source}\n${article.description}`);
}

// === Chargement des bonnes pratiques ===
async function loadBonnesPratiques() {
  const container = document.querySelector('.practices-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_bonnes_pratiques.php');
    const data = await response.json();
    if (data.success) {
      container.innerHTML = data.pratiques.map(pratique => `
        <div class="practice-item">
          <h3>${pratique.title}</h3>
          <p>${pratique.description}</p>
        </div>
      `).join('');
    }
  } catch (error) {
    console.error('Erreur chargement bonnes pratiques', error);
  }
}

// === Chargement des mises à jour juridiques ===
async function loadMisesAJourJuridiques() {
  const container = document.querySelector('.legal-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_mises_a_jour_juridiques.php');
    const data = await response.json();
    if (data.success) {
      container.innerHTML = data.mises_a_jour.map(update => `
        <div class="legal-item ${update.urgence ? 'urgent' : ''}">
          <div class="legal-date">${update.date_maj}</div>
          <h3>${update.titre}</h3>
          <p>${update.description}</p>
        </div>
      `).join('');
    }
  } catch (error) {
    console.error('Erreur chargement MAJ juridiques', error);
  }
}

// === Chargement des tendances du moment ===
async function loadTendances() {
  const container = document.querySelector('.trends-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_tendances.php');
    const data = await response.json();
    if (data.success) {
      container.innerHTML = data.tendances.map(trend => `
        <div class="trend-item ${trend.statut}">
          <div class="trend-badge">${trend.badge}</div>
          <h3>${trend.titre}</h3>
          <p>${trend.description}</p>
          <div class="trend-stats">
            <span>${trend.evolution}</span>
            <span>${trend.impact}</span>
          </div>
        </div>
      `).join('');
    }
  } catch (error) {
    console.error('Erreur chargement tendances', error);
  }
}

// === Formatage de date ===
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('fr-FR', {
    year: 'numeric', month: 'long', day: 'numeric'
  });
}

// === Dernière mise à jour ===
function updateLastUpdateTime() {
  const el = document.getElementById('lastUpdate');
  if (el) {
    const now = new Date();
    el.textContent = `Dernière mise à jour : ${now.toLocaleString('fr-FR')}`;
  }
}

// === Initialisation ===
document.addEventListener('DOMContentLoaded', function() {
  loadArticles();
  loadBonnesPratiques();
  loadMisesAJourJuridiques();
  loadTendances();
  updateLastUpdateTime();
});