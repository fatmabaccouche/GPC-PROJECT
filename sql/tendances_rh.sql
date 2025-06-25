-- Base de données pour Tendances RH
-- Créer les tables nécessaires

-- Table pour les articles RH
CREATE TABLE IF NOT EXISTS articles_rh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    source VARCHAR(100) NOT NULL,
    extrait TEXT NOT NULL,
    url VARCHAR(500) NOT NULL,
    date_publication DATE NOT NULL,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les bonnes pratiques RH
CREATE TABLE IF NOT EXISTS bonnes_pratiques_rh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    ordre_affichage INT DEFAULT 0,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les mises à jour juridiques
CREATE TABLE IF NOT EXISTS mises_a_jour_juridiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    date_maj VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    urgence BOOLEAN DEFAULT FALSE,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les tendances du moment
CREATE TABLE IF NOT EXISTS tendances_moment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    badge_type ENUM('hot', 'rising', 'stable') DEFAULT 'stable',
    badge_text VARCHAR(50) NOT NULL,
    stat1 VARCHAR(100),
    stat2 VARCHAR(100),
    ordre_affichage INT DEFAULT 0,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour les citations inspirantes
CREATE TABLE IF NOT EXISTS citations_rh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texte TEXT NOT NULL,
    source VARCHAR(255) NOT NULL,
    actif BOOLEAN DEFAULT TRUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insérer des données d'exemple pour les articles RH
INSERT INTO articles_rh (titre, source, extrait, url, date_publication) VALUES
('5 Tendances RH qui transforment le workplace en 2024', 'HR Bartender', 'Découvrez les innovations qui redéfinissent l\'expérience employé et l\'efficacité RH.', 'https://www.hrbartender.com/', '2024-12-15'),
('L\'art du feedback constructif : guide pratique', 'HR Bartender', 'Comment donner un feedback efficace qui motive et fait progresser vos équipes.', 'https://www.hrbartender.com/', '2024-12-12'),
('Recrutement : au-delà du CV, évaluer les soft skills', 'HR Bartender', 'Nouvelles méthodes pour identifier les compétences comportementales essentielles.', 'https://www.hrbartender.com/', '2024-12-10'),
('Gérer les conflits en équipe : stratégies éprouvées', 'Evil HR Lady', 'Techniques de médiation et de résolution de conflits pour managers RH.', 'https://www.evilhrlady.org/', '2024-12-14'),
('Télétravail : éviter les pièges juridiques', 'Evil HR Lady', 'Points d\'attention légaux pour sécuriser vos accords de télétravail.', 'https://www.evilhrlady.org/', '2024-12-11'),
('Performance management : erreurs à éviter', 'Evil HR Lady', 'Les écueils courants dans l\'évaluation des performances et comment les contourner.', 'https://www.evilhrlady.org/', '2024-12-08'),
('IA en RH : opportunités et défis éthiques', 'HR Dive', 'Comment intégrer l\'intelligence artificielle tout en préservant l\'humain.', 'https://www.hrdive.com/', '2024-12-13'),
('Bien-être mental : nouvelles approches en entreprise', 'HR Dive', 'Programmes innovants pour soutenir la santé mentale des collaborateurs.', 'https://www.hrdive.com/', '2024-12-09'),
('Diversité et inclusion : mesurer l\'impact réel', 'HR Dive', 'KPIs et métriques pour évaluer l\'efficacité de vos initiatives D&I.', 'https://www.hrdive.com/', '2024-12-07'),
('Formation continue : révolution du microlearning', 'Human Resources Today', 'Comment les modules courts transforment l\'apprentissage en entreprise.', 'https://www.humanresourcestoday.com/', '2024-12-06'),
('Rétention des talents : stratégies gagnantes', 'Human Resources Today', 'Méthodes éprouvées pour fidéliser vos meilleurs collaborateurs.', 'https://www.humanresourcestoday.com/', '2024-12-05'),
('Onboarding digital : meilleures pratiques', 'Human Resources Today', 'Optimiser l\'intégration des nouveaux employés à l\'ère numérique.', 'https://www.humanresourcestoday.com/', '2024-12-04');

-- Insérer des bonnes pratiques RH
INSERT INTO bonnes_pratiques_rh (titre, description, ordre_affichage) VALUES
('Encourager le feedback régulier', 'Mettre en place des entretiens de suivi mensuels pour maintenir l\'engagement des équipes.', 1),
('Former à la gestion du stress', 'Proposer des ateliers de bien-être et de gestion du stress pour prévenir le burnout.', 2),
('Développer l\'autonomie', 'Donner plus de responsabilités et de liberté dans l\'organisation du travail.', 3),
('Personnaliser les parcours de formation', 'Adapter les formations aux besoins spécifiques de chaque collaborateur.', 4),
('Favoriser la mobilité interne', 'Créer des opportunités d\'évolution et de changement de poste en interne.', 5),
('Promouvoir l\'équilibre vie pro/perso', 'Mettre en place des politiques flexibles pour concilier travail et vie personnelle.', 6),
('Investir dans la reconnaissance', 'Développer des programmes de reconnaissance pour valoriser les contributions.', 7);

-- Insérer des mises à jour juridiques
INSERT INTO mises_a_jour_juridiques (titre, date_maj, description, urgence) VALUES
('Nouvelle réglementation sur le télétravail', 'Décembre 2024', 'Mise à jour des accords de télétravail : nouvelles obligations pour les employeurs concernant l\'équipement et la prise en charge des frais.', FALSE),
('Index égalité professionnelle', 'Novembre 2024', 'Nouvelles modalités de calcul et de publication de l\'index égalité femmes-hommes pour 2025.', FALSE),
('Formation professionnelle', 'Octobre 2024', 'Évolution du CPF et nouvelles modalités de financement des formations courtes.', FALSE),
('Droit à la déconnexion renforcé', 'Septembre 2024', 'Nouvelles obligations concernant le respect des temps de repos et la déconnexion numérique.', FALSE);

-- Insérer des tendances du moment
INSERT INTO tendances_moment (titre, description, badge_type, badge_text, stat1, stat2, ordre_affichage) VALUES
('Intelligence Artificielle en RH', 'L\'IA révolutionne le recrutement, l\'analyse des performances et la gestion des talents.', 'hot', '🔥 Tendance', '+65% d\'adoption', 'ROI: +40%', 1),
('Bien-être mental au travail', 'Focus croissant sur la santé mentale et la prévention du burnout.', 'rising', '📈 En hausse', '+78% d\'intérêt', 'Budget: +25%', 2),
('Travail hybride', 'Le modèle hybride se stabilise comme nouvelle norme organisationnelle.', 'stable', '⚡ Stable', '85% d\'entreprises', 'Satisfaction: 92%', 3),
('People Analytics', 'Utilisation des données pour optimiser les décisions RH et prédire les tendances.', 'rising', '📈 En hausse', '+45% d\'adoption', 'Précision: 87%', 4);

-- Insérer des citations inspirantes
INSERT INTO citations_rh (texte, source) VALUES
('85% des emplois de 2030 n\'existent pas encore aujourd\'hui', 'World Economic Forum'),
('Les entreprises avec des employés engagés sont 23% plus rentables', 'Gallup State of the Workplace'),
('78% des RH considèrent l\'IA comme prioritaire pour 2025', 'Deloitte Human Capital Trends'),
('Le coût du turnover représente 150% du salaire annuel d\'un employé', 'Society for Human Resource Management'),
('92% des employés préfèrent le travail hybride', 'Microsoft Work Trend Index'),
('Les entreprises diversifiées ont 35% plus de chances de surperformer', 'McKinsey Diversity Report'),
('67% des employés souhaitent plus de formation continue', 'LinkedIn Learning Report'),
('La reconnaissance améliore la productivité de 31%', 'Harvard Business Review');
