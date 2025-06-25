// === Culture & Valeurs - JavaScript Dynamique ===

// Données des valeurs RH
const valeurs = [
  {
    nom: "Innovation",
    description: "Créativité et amélioration continue",
    icone: "https://cdn-icons-png.flaticon.com/128/1126/1126453.png",
    couleur: "#244e92"
  },
  {
    nom: "Respect",
    description: "Environnement inclusif et bienveillant",
    icone: "https://cdn-icons-png.flaticon.com/128/9077/9077962.png",
    couleur: "#244e92"
  },
  {
    nom: "Excellence",
    description: "Rigueur et professionnalisme",
    icone: "https://cdn-icons-png.flaticon.com/128/7046/7046888.png",
    couleur: "#244e92"
  },
  {
    nom: "Collaboration",
    description: "Travail d'équipe et communication",
    icone: "https://cdn-icons-png.flaticon.com/128/6808/6808956.png",
    couleur: "#244e92"
  },
  {
    nom: "Développement",
    description: "Croissance personnelle et professionnelle",
    icone: "https://cdn-icons-png.flaticon.com/128/10929/10929932.png",
    couleur: "#244e92"
  },
  {
    nom: "Engagement",
    description: "Responsabilité et objectifs",
    icone: "https://cdn-icons-png.flaticon.com/128/2680/2680988.png",
    couleur: "#244e92"
  }
];

// Citations inspirantes
const citations = [
  {
    texte: "Seul on va plus vite, ensemble on va plus loin.",
    auteur: "Proverbe africain"
  },
  {
    texte: "La diversité est une force, l'inclusion est un choix, l'appartenance est un sentiment.",
    auteur: "Arthur Chan"
  },
  {
    texte: "Le talent gagne des matchs, mais l'esprit d'équipe gagne des championnats.",
    auteur: "Michael Jordan"
  },
  {
    texte: "L'innovation distingue un leader d'un suiveur.",
    auteur: "Steve Jobs"
  },
  {
    texte: "La culture mange la stratégie au petit-déjeuner.",
    auteur: "Peter Drucker"
  },
  {
    texte: "Investir dans les gens, c'est investir dans l'avenir.",
    auteur: "Anonyme"
  }
];



// === Quiz RH Diagnostic ===
const quizQuestions = [
  {
    id: 1,
    category: 'motivation',
    question: "Comment évaluez-vous le niveau de motivation général de vos équipes ?",
    options: [
      { text: "Très élevé - Les équipes sont enthousiastes et proactives", score: 5 },
      { text: "Élevé - La plupart des collaborateurs sont motivés", score: 4 },
      { text: "Moyen - Motivation variable selon les équipes", score: 3 },
      { text: "Faible - Signes de démotivation visibles", score: 2 },
      { text: "Très faible - Problèmes de motivation généralisés", score: 1 }
    ]
  },
  {
    id: 2,
    category: 'communication',
    question: "La communication interne dans votre organisation est-elle efficace ?",
    options: [
      { text: "Excellente - Information fluide à tous les niveaux", score: 5 },
      { text: "Bonne - Communication généralement claire", score: 4 },
      { text: "Correcte - Quelques améliorations nécessaires", score: 3 },
      { text: "Insuffisante - Problèmes de communication fréquents", score: 2 },
      { text: "Défaillante - Communication très problématique", score: 1 }
    ]
  },
  {
    id: 3,
    category: 'culture',
    question: "Les valeurs de l'entreprise sont-elles bien intégrées par les collaborateurs ?",
    options: [
      { text: "Parfaitement - Valeurs vécues au quotidien", score: 5 },
      { text: "Bien - Majorité des collaborateurs adhèrent", score: 4 },
      { text: "Partiellement - Intégration inégale", score: 3 },
      { text: "Peu - Valeurs peu connues ou appliquées", score: 2 },
      { text: "Pas du tout - Déconnexion totale", score: 1 }
    ]
  },
  {
    id: 4,
    category: 'motivation',
    question: "Comment les collaborateurs perçoivent-ils les opportunités de développement ?",
    options: [
      { text: "Excellentes - Nombreuses possibilités d'évolution", score: 5 },
      { text: "Bonnes - Opportunités régulières", score: 4 },
      { text: "Limitées - Quelques possibilités", score: 3 },
      { text: "Rares - Peu d'opportunités", score: 2 },
      { text: "Inexistantes - Aucune perspective", score: 1 }
    ]
  },
  {
    id: 5,
    category: 'communication',
    question: "Les feedbacks et retours sont-ils réguliers et constructifs ?",
    options: [
      { text: "Très réguliers - Feedback continu et de qualité", score: 5 },
      { text: "Réguliers - Retours fréquents", score: 4 },
      { text: "Occasionnels - Feedback irrégulier", score: 3 },
      { text: "Rares - Peu de retours", score: 2 },
      { text: "Absents - Pas de culture du feedback", score: 1 }
    ]
  },
  {
    id: 6,
    category: 'culture',
    question: "L'ambiance de travail et la cohésion d'équipe sont-elles satisfaisantes ?",
    options: [
      { text: "Excellentes - Très bonne ambiance générale", score: 5 },
      { text: "Bonnes - Ambiance positive", score: 4 },
      { text: "Correctes - Ambiance acceptable", score: 3 },
      { text: "Tendues - Quelques tensions", score: 2 },
      { text: "Problématiques - Ambiance dégradée", score: 1 }
    ]
  },
  {
    id: 7,
    category: 'motivation',
    question: "Le niveau de reconnaissance et de récompense est-il adapté ?",
    options: [
      { text: "Très adapté - Reconnaissance régulière et valorisante", score: 5 },
      { text: "Adapté - Bonne reconnaissance des efforts", score: 4 },
      { text: "Partiellement - Reconnaissance irrégulière", score: 3 },
      { text: "Insuffisant - Peu de reconnaissance", score: 2 },
      { text: "Inexistant - Aucune reconnaissance", score: 1 }
    ]
  },
  {
    id: 8,
    category: 'communication',
    question: "Les objectifs et la stratégie sont-ils clairement communiqués ?",
    options: [
      { text: "Très clairement - Vision partagée par tous", score: 5 },
      { text: "Clairement - Bonne compréhension générale", score: 4 },
      { text: "Moyennement - Compréhension partielle", score: 3 },
      { text: "Peu clairement - Confusion fréquente", score: 2 },
      { text: "Pas du tout - Objectifs flous", score: 1 }
    ]
  },
  {
    id: 9,
    category: 'culture',
    question: "L'équilibre vie professionnelle/vie personnelle est-il respecté ?",
    options: [
      { text: "Parfaitement - Excellent équilibre", score: 5 },
      { text: "Bien - Bon équilibre général", score: 4 },
      { text: "Correctement - Équilibre acceptable", score: 3 },
      { text: "Difficilement - Déséquilibre fréquent", score: 2 },
      { text: "Pas du tout - Déséquilibre chronique", score: 1 }
    ]
  },
  {
    id: 10,
    category: 'motivation',
    question: "Les collaborateurs se sentent-ils impliqués dans les décisions qui les concernent ?",
    options: [
      { text: "Totalement - Participation active aux décisions", score: 5 },
      { text: "Largement - Bonne implication", score: 4 },
      { text: "Partiellement - Implication limitée", score: 3 },
      { text: "Peu - Faible participation", score: 2 },
      { text: "Pas du tout - Aucune implication", score: 1 }
    ]
  }
];

let currentQuestionIndex = 0;
let quizAnswers = {};
let quizStarted = false;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
  initializeValueOfDay();
  initializeQuote();
  initializeQuizRH();
});

// === Valeur du jour ===
function initializeValueOfDay() {
  const today = new Date();
  const dayOfYear = Math.floor((today - new Date(today.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
  const valeurIndex = dayOfYear % valeurs.length;
  const valeur = valeurs[valeurIndex];
  
  const valueIcon = document.getElementById('valueIcon');
  const valueTitle = document.getElementById('valueTitle');
  const valueDescription = document.getElementById('valueDescription');
  const valueCard = document.querySelector('.value-card-dynamic');
  
  if (valueIcon && valueTitle && valueDescription && valueCard) {
    valueIcon.innerHTML = `<img src="${valeur.icone}" alt="${valeur.nom}" style="width: 32px; height: 32px;">`;
    valueTitle.textContent = valeur.nom;
    valueDescription.textContent = valeur.description;

    // Animation de l'icône
    valueIcon.style.animation = 'bounce 2s infinite';
  }
}

// === Citation inspirante ===
function initializeQuote() {
  const today = new Date();
  const dayOfYear = Math.floor((today - new Date(today.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
  const citationIndex = dayOfYear % citations.length;
  const citation = citations[citationIndex];

  const quoteText = document.getElementById('quoteText');
  const quoteAuthor = document.getElementById('quoteAuthor');

  if (quoteText && quoteAuthor) {
    quoteText.textContent = `"${citation.texte}"`;
    quoteAuthor.textContent = `- ${citation.auteur}`;
  }
}

// === Quiz RH Diagnostic ===
function initializeQuizRH() {
  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');
  const restartBtn = document.getElementById('restartBtn');
  const startQuizBtn = document.getElementById('startQuizBtn');

  if (nextBtn) nextBtn.addEventListener('click', nextQuestion);
  if (prevBtn) prevBtn.addEventListener('click', prevQuestion);
  if (restartBtn) restartBtn.addEventListener('click', restartQuiz);
  if (startQuizBtn) startQuizBtn.addEventListener('click', startQuiz);

  // Cacher le quiz au démarrage
  hideQuizContainer();
}

function startQuiz() {
  const quizContainer = document.getElementById('quizContainer');
  const startBtn = document.getElementById('startQuizBtn');

  if (quizContainer) quizContainer.style.display = 'block';
  if (startBtn) startBtn.style.display = 'none';

  // Réinitialiser le quiz
  currentQuestionIndex = 0;
  quizAnswers = {};

  displayQuestion();
}

function hideQuizContainer() {
  const quizContainer = document.getElementById('quizContainer');
  if (quizContainer) quizContainer.style.display = 'none';
}

function displayQuestion() {
  const question = quizQuestions[currentQuestionIndex];
  const questionTitle = document.getElementById('questionTitle');
  const quizOptions = document.getElementById('quizOptions');
  const progressFill = document.getElementById('progressFill');
  const progressText = document.getElementById('progressText');
  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');

  if (questionTitle) questionTitle.textContent = question.question;
  if (progressText) progressText.textContent = `Question ${currentQuestionIndex + 1} sur ${quizQuestions.length}`;
  if (progressFill) progressFill.style.width = `${((currentQuestionIndex + 1) / quizQuestions.length) * 100}%`;

  // Créer les options
  if (quizOptions) {
    quizOptions.innerHTML = '';
    question.options.forEach((option, index) => {
      const optionElement = document.createElement('div');
      optionElement.className = 'quiz-option';
      optionElement.textContent = option.text;
      optionElement.addEventListener('click', () => selectOption(index, option.score));

      // Marquer comme sélectionné si déjà répondu
      if (quizAnswers[question.id] && quizAnswers[question.id].optionIndex === index) {
        optionElement.classList.add('selected');
      }

      quizOptions.appendChild(optionElement);
    });
  }

  // Gérer les boutons de navigation
  if (prevBtn) prevBtn.disabled = currentQuestionIndex === 0;
  if (nextBtn) {
    nextBtn.disabled = !quizAnswers[question.id];
    nextBtn.textContent = currentQuestionIndex === quizQuestions.length - 1 ? 'Terminer' : 'Suivant';
  }
}

function selectOption(optionIndex, score) {
  const question = quizQuestions[currentQuestionIndex];
  quizAnswers[question.id] = {
    optionIndex: optionIndex,
    score: score,
    category: question.category
  };

  // Mettre à jour l'affichage
  const options = document.querySelectorAll('.quiz-option');
  options.forEach((option, index) => {
    option.classList.toggle('selected', index === optionIndex);
  });

  // Activer le bouton suivant
  const nextBtn = document.getElementById('nextBtn');
  if (nextBtn) nextBtn.disabled = false;
}

function nextQuestion() {
  if (currentQuestionIndex < quizQuestions.length - 1) {
    currentQuestionIndex++;
    displayQuestion();
  } else {
    // Quiz terminé
    calculateResults();
  }
}

function prevQuestion() {
  if (currentQuestionIndex > 0) {
    currentQuestionIndex--;
    displayQuestion();
  }
}

function calculateResults() {
  const scores = {
    motivation: { total: 0, count: 0 },
    communication: { total: 0, count: 0 },
    culture: { total: 0, count: 0 }
  };

  // Calculer les scores par catégorie
  Object.values(quizAnswers).forEach(answer => {
    scores[answer.category].total += answer.score;
    scores[answer.category].count++;
  });

  // Convertir en pourcentages
  const results = {};
  Object.keys(scores).forEach(category => {
    const average = scores[category].total / scores[category].count;
    results[category] = Math.round((average / 5) * 100);
  });

  displayResults(results);
}

function displayResults(results) {
  // Cacher le quiz et afficher les résultats
  const quizContainer = document.getElementById('quizContainer');
  const quizResults = document.getElementById('quizResults');

  if (quizContainer) quizContainer.style.display = 'none';
  if (quizResults) quizResults.style.display = 'block';

  // Afficher les scores
  updateScoreCircle('motivationScore', results.motivation);
  updateScoreCircle('cultureScore', results.culture);
  updateScoreCircle('communicationScore', results.communication);

  // Générer les analyses
  generateAnalysis(results);
  generateSynthesis(results);
}

function updateScoreCircle(elementId, score) {
  const element = document.getElementById(elementId);
  if (element) {
    const angle = (score / 100) * 360;
    element.style.background = `conic-gradient(#244e92 ${angle}deg, #e5e7eb ${angle}deg)`;
    element.innerHTML = `<span>${score}%</span>`;
  }
}

function generateAnalysis(results) {
  const analyses = {
    motivation: getMotivationAnalysis(results.motivation),
    culture: getCultureAnalysis(results.culture),
    communication: getCommunicationAnalysis(results.communication)
  };

  // Afficher les analyses
  const motivationAnalysis = document.getElementById('motivationAnalysis');
  const cultureAnalysis = document.getElementById('cultureAnalysis');
  const communicationAnalysis = document.getElementById('communicationAnalysis');

  if (motivationAnalysis) motivationAnalysis.textContent = analyses.motivation;
  if (cultureAnalysis) cultureAnalysis.textContent = analyses.culture;
  if (communicationAnalysis) communicationAnalysis.textContent = analyses.communication;
}

function getMotivationAnalysis(score) {
  if (score >= 80) return "Excellent niveau de motivation. Vos équipes sont engagées et enthousiastes.";
  if (score >= 60) return "Bon niveau de motivation avec quelques axes d'amélioration possibles.";
  if (score >= 40) return "Motivation modérée. Des actions ciblées sont recommandées.";
  if (score >= 20) return "Niveau de motivation préoccupant. Intervention urgente nécessaire.";
  return "Situation critique de démotivation. Plan d'action immédiat requis.";
}

function getCultureAnalysis(score) {
  if (score >= 80) return "Culture d'entreprise forte et bien intégrée par les collaborateurs.";
  if (score >= 60) return "Culture positive avec quelques aspects à renforcer.";
  if (score >= 40) return "Culture en développement. Travail sur les valeurs nécessaire.";
  if (score >= 20) return "Culture faible. Redéfinition des valeurs recommandée.";
  return "Absence de culture partagée. Reconstruction complète nécessaire.";
}

function getCommunicationAnalysis(score) {
  if (score >= 80) return "Communication interne excellente et fluide à tous les niveaux.";
  if (score >= 60) return "Bonne communication avec des améliorations ponctuelles possibles.";
  if (score >= 40) return "Communication correcte mais perfectible sur plusieurs aspects.";
  if (score >= 20) return "Problèmes de communication significatifs à résoudre.";
  return "Communication défaillante. Refonte complète du système nécessaire.";
}

function generateSynthesis(results) {
  const overallScore = Math.round((results.motivation + results.culture + results.communication) / 3);
  const synthesisContent = document.getElementById('synthesisContent');
  const actionPriorities = document.getElementById('actionPriorities');

  // Synthèse générale
  let synthesis = getSynthesisText(overallScore, results);
  if (synthesisContent) synthesisContent.textContent = synthesis;

  // Priorités d'action
  const priorities = getActionPriorities(results);
  if (actionPriorities) {
    actionPriorities.innerHTML = '';
    priorities.forEach(priority => {
      const li = document.createElement('li');
      li.textContent = priority;
      actionPriorities.appendChild(li);
    });
  }
}



// === Animations CSS via JavaScript ===
function addAnimations() {
  const style = document.createElement('style');
  style.textContent = `
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
      }
      40% {
        transform: translateY(-10px);
      }
      60% {
        transform: translateY(-5px);
      }
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    

  `;
  document.head.appendChild(style);
}

// Ajouter les animations au chargement
addAnimations();

// Fonction pour changer la valeur manuellement (pour test)
function changeValue() {
  const randomIndex = Math.floor(Math.random() * valeurs.length);
  const valeur = valeurs[randomIndex];
  
  const valueIcon = document.getElementById('valueIcon');
  const valueTitle = document.getElementById('valueTitle');
  const valueDescription = document.getElementById('valueDescription');
  const valueCard = document.querySelector('.value-card-dynamic');
  
  if (valueIcon && valueTitle && valueDescription && valueCard) {
    valueIcon.innerHTML = `<img src="${valeur.icone}" alt="${valeur.nom}" style="width: 32px; height: 32px;">`;
    valueTitle.textContent = valeur.nom;
    valueDescription.textContent = valeur.description;
  }
}

// Fonction pour changer la citation manuellement (pour test)
function changeQuote() {
  const randomIndex = Math.floor(Math.random() * citations.length);
  const citation = citations[randomIndex];
  
  const quoteText = document.getElementById('quoteText');
  const quoteAuthor = document.getElementById('quoteAuthor');
  
  if (quoteText && quoteAuthor) {
    quoteText.textContent = `"${citation.texte}"`;
    quoteAuthor.textContent = `- ${citation.auteur}`;
  }
}

function getSynthesisText(overallScore, results) {
  const weakestArea = Object.keys(results).reduce((a, b) => results[a] < results[b] ? a : b);
  const strongestArea = Object.keys(results).reduce((a, b) => results[a] > results[b] ? a : b);

  let synthesis = `Votre diagnostic RH révèle un score global de ${overallScore}%. `;

  if (overallScore >= 75) {
    synthesis += "Votre stratégie RH est globalement efficace avec des résultats très satisfaisants. ";
  } else if (overallScore >= 50) {
    synthesis += "Votre stratégie RH présente des bases solides avec des axes d'amélioration identifiés. ";
  } else {
    synthesis += "Votre stratégie RH nécessite une révision approfondie pour améliorer l'efficacité. ";
  }

  synthesis += `Votre point fort principal est la ${getAreaName(strongestArea)} (${results[strongestArea]}%), `;
  synthesis += `tandis que la ${getAreaName(weakestArea)} (${results[weakestArea]}%) nécessite une attention prioritaire.`;

  return synthesis;
}

function getAreaName(area) {
  const names = {
    motivation: 'motivation des équipes',
    culture: 'culture d\'entreprise',
    communication: 'communication interne'
  };
  return names[area];
}

function getActionPriorities(results) {
  const priorities = [];
  const sortedAreas = Object.keys(results).sort((a, b) => results[a] - results[b]);

  // Priorités basées sur les scores les plus faibles
  sortedAreas.forEach(area => {
    if (results[area] < 60) {
      priorities.push(...getSpecificActions(area, results[area]));
    }
  });

  // Si tout va bien, proposer des actions d'optimisation
  if (priorities.length === 0) {
    priorities.push("Maintenir les bonnes pratiques actuelles");
    priorities.push("Mettre en place des indicateurs de suivi continu");
    priorities.push("Développer des programmes d'excellence RH");
  }

  return priorities.slice(0, 5);
}

function getSpecificActions(area, score) {
  const actions = {
    motivation: [
      "Mettre en place un programme de reconnaissance",
      "Développer les opportunités de formation",
      "Améliorer l'équilibre vie pro/perso",
      "Créer des parcours d'évolution clairs"
    ],
    culture: [
      "Organiser des ateliers sur les valeurs",
      "Renforcer la cohésion d'équipe",
      "Améliorer l'intégration des nouveaux",
      "Développer l'esprit d'appartenance"
    ],
    communication: [
      "Structurer la communication descendante",
      "Mettre en place des feedbacks réguliers",
      "Améliorer la transparence",
      "Développer l'écoute active"
    ]
  };

  return score < 40 ? actions[area] : actions[area].slice(0, 2);
}

function restartQuiz() {
  currentQuestionIndex = 0;
  quizAnswers = {};

  const startBtn = document.getElementById('startQuizBtn');
  const quizContainer = document.getElementById('quizContainer');
  const quizResults = document.getElementById('quizResults');

  if (startBtn) startBtn.style.display = 'inline-block';
  if (quizContainer) quizContainer.style.display = 'none';
  if (quizResults) quizResults.style.display = 'none';
}



// Exposer les fonctions pour les tests
window.changeValue = changeValue;
window.changeQuote = changeQuote;
