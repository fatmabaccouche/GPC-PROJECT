// === Tendances RH - Version simplifiée ===

// Variables globales
let currentInspiration = 0;
let allArticles = [];
let displayedArticles = 3;
let showingAll = false;

// Citations inspirantes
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
  },
  {
    text: "Le coût du turnover représente 150% du salaire annuel d'un employé",
    source: "Society for Human Resource Management"
  },
  {
    text: "92% des employés préfèrent le travail hybride",
    source: "Microsoft Work Trend Index"
  }
];

// Articles de fallback
const fallbackArticles = [
  {
    title: "5 Tendances RH qui transforment le workplace en 2024",
    excerpt: "Découvrez les innovations qui redéfinissent l'expérience employé et l'efficacité RH.",
    date: "2024-12-15",
    source: "HR Bartender",
    sourceUrl: "https://www.hrbartender.com/"
  },
  {
    title: "L'art du feedback constructif : guide pratique",
    excerpt: "Comment donner un feedback efficace qui motive et fait progresser vos équipes.",
    date: "2024-12-12",
    source: "HR Bartender",
    sourceUrl: "https://www.hrbartender.com/"
  },
  {
    title: "IA en RH : opportunités et défis éthiques",
    excerpt: "Comment intégrer l'intelligence artificielle tout en préservant l'humain.",
    date: "2024-12-13",
    source: "HR Dive",
    sourceUrl: "https://www.hrdive.com/"
  },
  {
    title: "Bien-être mental : nouvelles approches en entreprise",
    excerpt: "Programmes innovants pour soutenir la santé mentale des collaborateurs.",
    date: "2024-12-09",
    source: "HR Dive",
    sourceUrl: "https://www.hrdive.com/"
  },
  {
    title: "Formation continue : révolution du microlearning",
    excerpt: "Comment les modules courts transforment l'apprentissage en entreprise.",
    date: "2024-12-06",
    source: "Human Resources Today",
    sourceUrl: "https://www.humanresourcestoday.com/"
  }
];

// Bonnes pratiques
const bonnesPratiques = [
  {
    titre: "Encourager le feedback régulier",
    description: "Mettre en place des entretiens de suivi mensuels pour maintenir l'engagement des équipes."
  },
  {
    titre: "Former à la gestion du stress",
    description: "Proposer des ateliers de bien-être et de gestion du stress pour prévenir le burnout."
  },
  {
    titre: "Développer l'autonomie",
    description: "Donner plus de responsabilités et de liberté dans l'organisation du travail."
  },
  {
    titre: "Personnaliser les parcours de formation",
    description: "Adapter les formations aux besoins spécifiques de chaque collaborateur."
  },
  {
    titre: "Favoriser la mobilité interne",
    description: "Créer des opportunités d'évolution et de changement de poste en interne."
  }
];

// Tendances du moment
const tendancesMoment = [
  {
    titre: "Intelligence Artificielle en RH",
    description: "L'IA révolutionne le recrutement, l'analyse des performances et la gestion des talents.",
    badge_type: "hot",
    badge_text: "🔥 Tendance",
    stat1: "+65% d'adoption",
    stat2: "ROI: +40%"
  },
  {
    titre: "Bien-être mental au travail",
    description: "Focus croissant sur la santé mentale et la prévention du burnout.",
    badge_type: "rising",
    badge_text: "📈 En hausse",
    stat1: "+78% d'intérêt",
    stat2: "Budget: +25%"
  },
  {
    titre: "Travail hybride",
    description: "Le modèle hybride se stabilise comme nouvelle norme organisationnelle.",
    badge_type: "stable",
    badge_text: "⚡ Stable",
    stat1: "85% d'entreprises",
    stat2: "Satisfaction: 92%"
  }
];

// Mises à jour juridiques
const misesAJourJuridiques = [
  {
    titre: "Nouvelle réglementation sur le télétravail",
    date_maj: "Décembre 2024",
    description: "Mise à jour des accords de télétravail : nouvelles obligations pour les employeurs concernant l'équipement et la prise en charge des frais.",
    urgence: false
  },
  {
    titre: "Index égalité professionnelle",
    date_maj: "Novembre 2024",
    description: "Nouvelles modalités de calcul et de publication de l'index égalité femmes-hommes pour 2025.",
    urgence: false
  },
  {
    titre: "Formation professionnelle",
    date_maj: "Octobre 2024",
    description: "Évolution du CPF et nouvelles modalités de financement des formations courtes.",
    urgence: false
  }
];

// === Fonctions de chargement ===

async function loadArticles() {
  const container = document.getElementById('articlesContainer');
  const loading = document.getElementById('articlesLoading');

  try {
    const response = await fetch('../api/get_articles.php');
    const result = await response.json();

    if (result.success && result.data.length > 0) {
      allArticles = result.data;
      console.log('✅ Articles récupérés depuis le flux RSS');
    } else {
      allArticles = [...fallbackArticles];
      console.log('⚠️ API vide, utilisation des articles de secours');
    }
  } catch (error) {
    console.log('❌ Erreur pendant le chargement du flux RSS, fallback utilisé');
    allArticles = [...fallbackArticles];
  }

  if (loading) loading.style.display = 'none';
  displayArticles();
}

function displayArticles() {
  const container = document.getElementById('articlesContainer');
  if (!container || !allArticles) return;

  const articlesHTML = allArticles.slice(0, 6).map((article, index) => {
    // Vérifier que l'article a un lien valide
    const articleLink = article.link || '#';
    const isValidLink = articleLink !== '#' && articleLink.startsWith('http');

    return `
    <div class="article-item">
      <div class="article-meta">
        <span class="article-source">${article.source || 'HR News'}</span>
        <span class="article-date">${formatDate(article.date || article.pubDate)}</span>
      </div>
      <h3 class="article-title">${article.title}</h3>
      <p class="article-excerpt">${truncateText(article.description || '', 120)}</p>
      <div class="article-actions">
        <button onclick="showArticleDetails(${index})" class="btn-details">Voir détails</button>
        ${isValidLink ?
          `<a href="${articleLink}" target="_blank" rel="noopener noreferrer" class="btn-read">Lire l'article</a>` :
          `<button onclick="alert('Lien non disponible')" class="btn-read disabled">Lien non disponible</button>`
        }
      </div>
    </div>
    `;
  }).join('');

  container.innerHTML = articlesHTML;
}

function showArticleDetails(index) {
  console.log('showArticleDetails appelée avec index:', index);
  console.log('allArticles:', allArticles);

  if (!allArticles || allArticles.length === 0) {
    console.error('Aucun article disponible');
    alert('Aucun article disponible pour le moment.');
    return;
  }

  if (!allArticles[index]) {
    console.error('Article non trouvé à l\'index:', index, 'Articles disponibles:', allArticles.length);
    alert('Article non trouvé.');
    return;
  }

  const article = allArticles[index];
  console.log('Article trouvé:', article);

  // Créer la modal
  const modal = document.createElement('div');
  modal.className = 'article-modal';
  modal.innerHTML = `
    <div class="modal-overlay" onclick="closeArticleModal()"></div>
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-source">${article.source || 'HR News'}</div>
        <button class="modal-close" onclick="closeArticleModal()">×</button>
      </div>
      <div class="modal-body">
        <h2>${article.title}</h2>
        <div class="modal-meta">
          <span class="modal-date">${formatDate(article.date || article.pubDate)}</span>
        </div>
        <div class="modal-description">
          ${article.description || 'Description non disponible.'}
        </div>
        <div class="modal-actions">
          ${article.link && article.link.startsWith('http') ?
            `<a href="${article.link}" target="_blank" rel="noopener noreferrer" class="btn-primary">
              Lire l'article complet
            </a>` :
            `<button onclick="alert('Lien non disponible pour cet article')" class="btn-primary disabled">
              Lien non disponible
            </button>`
          }
        </div>
      </div>
    </div>
  `;

  document.body.appendChild(modal);

  // Ajouter la classe pour l'animation
  setTimeout(() => {
    modal.classList.add('show');
  }, 10);
}

function closeArticleModal() {
  const modal = document.querySelector('.article-modal');
  if (modal) {
    modal.classList.remove('show');
    setTimeout(() => {
      modal.remove();
    }, 300);
  }
}

function formatDate(dateString) {
  if (!dateString) return 'Date inconnue';

  try {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  } catch (error) {
    return 'Date inconnue';
  }
}

function truncateText(text, maxLength) {
  if (!text) return '';
  if (text.length <= maxLength) return text;
  return text.substring(0, maxLength) + '...';
}

async function loadBonnesPratiques() {
  const container = document.querySelector('.practices-container');
  if (!container) return;

  try {
    // Essayer de charger depuis l'API
    const response = await fetch('../api/get_bonnes_pratiques.php');
    if (response.ok) {
      const result = await response.json();
      if (result.success && result.data.length > 0) {
        const practicesHTML = result.data.map(pratique => `
          <div class="practice-item">
            <div class="practice-icon">✓</div>
            <div class="practice-content">
              <h3>${pratique.titre}</h3>
              <p>${pratique.description}</p>
            </div>
          </div>
        `).join('');

        container.innerHTML = practicesHTML;
        console.log('✅ Bonnes pratiques chargées depuis l\'API');
        return;
      }
    }
  } catch (error) {
    console.log('⚠️ API indisponible, utilisation du fallback pour les bonnes pratiques');
  }

  // Fallback avec données statiques
  const practicesHTML = bonnesPratiques.map(pratique => `
    <div class="practice-item">
      <div class="practice-icon">✓</div>
      <div class="practice-content">
        <h3>${pratique.titre}</h3>
        <p>${pratique.description}</p>
      </div>
    </div>
  `).join('');

  container.innerHTML = practicesHTML;
}

function loadMisesAJourJuridiques() {
  const container = document.querySelector('.legal-container');
  if (container) {
    const legalHTML = misesAJourJuridiques.map(update => `
      <div class="legal-item ${update.urgence ? 'urgent' : ''}">
        <div class="legal-date">${update.date_maj}</div>
        <div class="legal-content">
          <h3>${update.titre}</h3>
          <p>${update.description}</p>
        </div>
      </div>
    `).join('');
    
    container.innerHTML = legalHTML;
  }
}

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
      console.log('✅ Tendances récupérées depuis l\'API');
    } else {
      // Fallback avec les données statiques
      const trendsHTML = tendancesMoment.map(trend => `
        <div class="trend-item">
          <div class="trend-badge ${trend.badge_type}">${trend.badge_text}</div>
          <h3>${trend.titre}</h3>
          <p>${trend.description}</p>
          <div class="trend-stats">
            <span class="stat">${trend.stat1}</span>
            <span class="stat">${trend.stat2}</span>
          </div>
        </div>
      `).join('');

      container.innerHTML = trendsHTML;
      console.log('⚠️ API vide, utilisation des tendances de secours');
    }
  } catch (error) {
    console.log('❌ Erreur pendant le chargement des tendances, fallback utilisé');
    // Fallback avec les données statiques
    const trendsHTML = tendancesMoment.map(trend => `
      <div class="trend-item">
        <div class="trend-badge ${trend.badge_type}">${trend.badge_text}</div>
        <h3>${trend.titre}</h3>
        <p>${trend.description}</p>
        <div class="trend-stats">
          <span class="stat">${trend.stat1}</span>
          <span class="stat">${trend.stat2}</span>
        </div>
      </div>
    `).join('');

    container.innerHTML = trendsHTML;
  }
}

function displayArticles() {
  const container = document.getElementById('articlesContainer');
  if (!container) return;
  
  const articlesToShow = showingAll ? allArticles : allArticles.slice(0, displayedArticles);
  
  const articlesHTML = articlesToShow.map((article, index) => `
    <div class="article-item">
      <div class="article-source">${article.source}</div>
      <div class="article-title" onclick="showArticleDetails(${index})" style="cursor: pointer; color: #244e92; font-weight: 600;">
        ${article.title}
      </div>
      <div class="article-excerpt">${article.excerpt}</div>
      <div class="article-meta">
        <span class="article-date">${formatDate(article.date)}</span>
        <button class="article-link" onclick="showArticleDetails(${index})">
          Voir les détails →
        </button>
      </div>
    </div>
  `).join('');
  
  const seeMoreButton = !showingAll && allArticles.length > displayedArticles ? `
    <div class="see-more-container">
      <button class="see-more-btn" onclick="toggleArticles()">
        Voir plus d'articles (${allArticles.length - displayedArticles} restants)
      </button>
    </div>
  ` : '';
  
  const seeLessButton = showingAll ? `
    <div class="see-more-container">
      <button class="see-more-btn" onclick="toggleArticles()">
        Voir moins d'articles
      </button>
    </div>
  ` : '';
  
  container.innerHTML = articlesHTML + seeMoreButton + seeLessButton;
}

function toggleArticles() {
  showingAll = !showingAll;
  displayArticles();
}

function showArticleDetails(index) {
  const articlesToShow = showingAll ? allArticles : allArticles.slice(0, displayedArticles);
  const article = articlesToShow[index];
  
  if (!article) return;
  
  const modal = document.createElement('div');
  modal.className = 'article-modal';
  modal.innerHTML = `
    <div class="modal-overlay" onclick="closeArticleModal()"></div>
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-source">${article.source}</div>
        <button class="modal-close" onclick="closeArticleModal()">×</button>
      </div>
      <div class="modal-body">
        <h2>${article.title}</h2>
        <div class="modal-date">${formatDate(article.date)}</div>
        <div class="modal-excerpt">${article.excerpt}</div>
        <div class="modal-content-text">
          <p>Cet article traite des dernières tendances et innovations dans le domaine des ressources humaines. Pour accéder au contenu complet et aux détails spécifiques, nous vous invitons à consulter l'article original sur le site source.</p>
        </div>
        <div class="modal-actions">
          <a href="${article.sourceUrl}" target="_blank" rel="noopener" class="btn-primary">
            Lire l'article complet sur ${article.source}
          </a>
          <button onclick="closeArticleModal()" class="btn-secondary">Fermer</button>
        </div>
      </div>
    </div>
  `;
  
  document.body.appendChild(modal);
  document.body.style.overflow = 'hidden';
}

function closeArticleModal() {
  const modal = document.querySelector('.article-modal');
  if (modal) {
    modal.remove();
    document.body.style.overflow = 'auto';
  }
}

// === Gestion des citations ===
function initializeInspiration() {
  setInterval(changeInspiration, 10000);
  
  const inspirationCard = document.getElementById('inspirationCard');
  if (inspirationCard) {
    inspirationCard.addEventListener('click', changeInspiration);
    inspirationCard.style.cursor = 'pointer';
  }
}

function changeInspiration() {
  currentInspiration = (currentInspiration + 1) % inspirations.length;
  const inspiration = inspirations[currentInspiration];
  
  const textElement = document.getElementById('inspirationText');
  const sourceElement = document.getElementById('inspirationSource');
  
  if (textElement && sourceElement) {
    textElement.style.opacity = '0';
    sourceElement.style.opacity = '0';
    
    setTimeout(() => {
      textElement.textContent = inspiration.text;
      sourceElement.textContent = `- ${inspiration.source}`;
      textElement.style.opacity = '1';
      sourceElement.style.opacity = '1';
    }, 300);
  }
}

// === Fonctions utilitaires ===
function formatDate(dateString) {
  const date = new Date(dateString);
  const options = { 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric' 
  };
  return date.toLocaleDateString('fr-FR', options);
}

function updateLastUpdateTime() {
  const lastUpdateElement = document.getElementById('lastUpdate');
  if (lastUpdateElement) {
    const now = new Date();
    const timeString = now.toLocaleString('fr-FR', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
    lastUpdateElement.textContent = `Dernière mise à jour: ${timeString}`;
  }
}

async function loadMisesAJourJuridiques() {
  const container = document.querySelector('.legal-container');
  if (!container) return;

  try {
    const response = await fetch('../api/get_mises_a_jour_juridiques.php');
    const result = await response.json();

    if (result.success && result.data.length > 0) {
      const legalHTML = result.data.map(update => `
        <div class="legal-item ${update.urgence ? 'urgent' : ''}">
          <div class="legal-date">${update.date_maj}</div>
          <div class="legal-content">
            <h3>${update.titre}</h3>
            <p>${update.description}</p>
            <div class="legal-source">Source: ${update.source}</div>
          </div>
        </div>
      `).join('');

      container.innerHTML = legalHTML;
      console.log('✅ Mises à jour juridiques récupérées depuis l\'API');
    } else {
      // Fallback avec des données statiques
      const fallbackHTML = `
        <div class="legal-item">
          <div class="legal-date">Décembre 2024</div>
          <div class="legal-content">
            <h3>Réforme des retraites : impact RH</h3>
            <p>Nouvelles modalités de départ à la retraite et impact sur la gestion des carrières.</p>
            <div class="legal-source">Source: Légifrance</div>
          </div>
        </div>
        <div class="legal-item urgent">
          <div class="legal-date">Décembre 2024</div>
          <div class="legal-content">
            <h3>Droit à la déconnexion renforcé</h3>
            <p>Nouvelles obligations concernant le respect des temps de repos.</p>
            <div class="legal-source">Source: Code du travail</div>
          </div>
        </div>
      `;

      container.innerHTML = fallbackHTML;
      console.log('⚠️ API vide, utilisation des mises à jour de secours');
    }
  } catch (error) {
    console.log('❌ Erreur pendant le chargement des mises à jour juridiques, fallback utilisé');
    // Fallback avec des données statiques
    const fallbackHTML = `
      <div class="legal-item">
        <div class="legal-date">Décembre 2024</div>
        <div class="legal-content">
          <h3>Réforme des retraites : impact RH</h3>
          <p>Nouvelles modalités de départ à la retraite et impact sur la gestion des carrières.</p>
          <div class="legal-source">Source: Légifrance</div>
        </div>
      </div>
    `;

    container.innerHTML = fallbackHTML;
  }
}

function forceUpdate() {
  console.log('🔄 Mise à jour forcée...');
  
  loadArticles();
  loadMisesAJourJuridiques();
  loadTendances();
  updateLastUpdateTime();
  
  const btn = document.querySelector('.btn-refresh');
  if (btn) {
    btn.style.transform = 'rotate(360deg)';
    setTimeout(() => {
      btn.style.transform = 'rotate(0deg)';
    }, 500);
  }
}

// === Initialisation ===
document.addEventListener('DOMContentLoaded', function() {
  console.log('🚀 Tendances RH - Version simplifiée chargée');
  
  loadArticles();
  loadMisesAJourJuridiques();
  loadTendances();
  initializeInspiration();
  updateLastUpdateTime();
  
  // Initialiser le bouton de refresh des articles
  const refreshBtn = document.getElementById('refreshArticles');
  if (refreshBtn) {
    refreshBtn.addEventListener('click', function() {
      this.style.transform = 'rotate(360deg)';
      setTimeout(() => {
        loadArticles();
        this.style.transform = 'rotate(0deg)';
      }, 500);
    });
  }
});



// Exposer les fonctions globalement
window.forceUpdate = forceUpdate;
window.toggleArticles = toggleArticles;
window.showArticleDetails = showArticleDetails;
window.closeArticleModal = closeArticleModal;
window.changeInspiration = changeInspiration;