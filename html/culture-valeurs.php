<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culture et Valeurs - RH GPC</title>
    <link rel="stylesheet" href="../css/culture-valeurs-new.css">
    <link rel="stylesheet" href="../css/sidebar.css">
</head>
<body>

    <!-- Sidebar -->
  <aside class="sidebar">
    <div id="sidebarContainer"></div>
  </aside>

  
  <main class="main">
    <!-- Header -->
    <header id="headerContainer"></header>

    <!-- Container principal -->
    <main class="app-container">
      <!-- Header de l'application -->
      <header class="app-header">
        <h1>Culture et Valeurs</h1>
        <div class="actions">
          <!-- Actions si nécessaire -->
        </div>
      </header>
            <!-- Blocs dynamiques -->
            <div class="dynamic-blocks">
                <!-- Valeur du jour -->
                <section class="dynamic-block value-of-day">
                    <div class="block-header">
                        <h2>Valeur du Jour</h2>
                    </div>
                    <div class="value-card-dynamic" id="valueOfDay">
                        <div class="value-icon-animated" id="valueIcon">
                            <img src="https://cdn-icons-png.flaticon.com/128/2103/2103633.png" alt="Innovation" id="valueIconImg">
                        </div>
                        <h3 id="valueTitle">Innovation</h3>
                        <p id="valueDescription">Nous encourageons la créativité et l'amélioration continue dans tous nos processus.</p>
                    </div>
                </section>

                <!-- Citation inspirante -->
                <section class="dynamic-block quote-section">
                    <div class="block-header">
                        <h2>Citation du jour</h2>
                    </div>
                    <div class="quote-card" id="quoteCard">
                        <blockquote id="quoteText">
                            "Seul on va plus vite, ensemble on va plus loin."
                        </blockquote>
                        <cite id="quoteAuthor">- Proverbe africain</cite>
                    </div>
                </section>


            </div>

            <!-- Quiz RH Diagnostic -->
            <section class="quiz-rh-section">
                <div class="quiz-header">
                    <h2 style="color: #222;">Diagnostic RH Interne</h2>
                    <p>Évaluation rapide de l'efficacité de votre stratégie RH</p>
                    <button class="btn-primary btn-start-quiz" id="startQuizBtn">
                        Commencer le Diagnostic
                    </button>
                </div>

                <div class="quiz-container" id="quizContainer">
                    <div class="quiz-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <span class="progress-text" id="progressText">Question 1 sur 10</span>
                    </div>

                    <div class="quiz-question-card" id="questionCard">
                        <h3 id="questionTitle">Chargement...</h3>
                        <div class="quiz-options" id="quizOptions">
                            <!-- Options générées dynamiquement -->
                        </div>
                        <div class="quiz-navigation">
                            <button class="btn-secondary" id="prevBtn" disabled>Précédent</button>
                            <button class="btn-primary" id="nextBtn" disabled>Suivant</button>
                        </div>
                    </div>
                </div>

                <div class="quiz-results" id="quizResults" style="display: none;">
                    <div class="results-header">
                        <h3>Analyse de votre Diagnostic RH</h3>
                    </div>

                    <div class="results-grid">
                        <div class="result-card motivation">
                            <h4>Motivation & Engagement</h4>
                            <div class="score-circle" id="motivationScore">0%</div>
                            <p id="motivationAnalysis">Analyse en cours...</p>
                        </div>

                        <div class="result-card culture">
                            <h4>Culture d'Entreprise</h4>
                            <div class="score-circle" id="cultureScore">0%</div>
                            <p id="cultureAnalysis">Analyse en cours...</p>
                        </div>

                        <div class="result-card communication">
                            <h4>Communication Interne</h4>
                            <div class="score-circle" id="communicationScore">0%</div>
                            <p id="communicationAnalysis">Analyse en cours...</p>
                        </div>
                    </div>

                    <div class="synthesis-section">
                        <h4>Synthèse & Recommandations</h4>
                        <div class="synthesis-content" id="synthesisContent">
                            <!-- Synthèse générée automatiquement -->
                        </div>

                        <div class="action-priorities">
                            <h5>Priorités d'Action Recommandées :</h5>
                            <ul id="actionPriorities">
                                <!-- Priorités générées automatiquement -->
                            </ul>
                        </div>

                        <div class="quiz-actions">
                            <button class="btn-secondary" id="restartBtn"> Refaire le Diagnostic</button>
                        </div>
                    </div>
                </div>


                    </div>
                </div>
            </section>

            <!-- Section Mission -->
            <section class="values-section">
                <div class="section-header">
                    <h2>Notre Mission</h2>
                </div>
                <div class="mission-card">
                    <p class="mission-text">
                        Développer et accompagner nos talents dans un environnement de travail épanouissant,
                        en favorisant l'innovation, la collaboration et l'excellence opérationnelle.
                    </p>
                </div>
            </section>

            <!-- Section Valeurs -->
            <section class="values-section">
                <div class="section-header">
                    <h2>Nos Valeurs Fondamentales</h2>
                </div>
                <div class="values-grid">
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/9077/9077962.png" alt="Respect" class="value-icon">
                        <h3>Respect</h3>
                        <p>Nous valorisons chaque individu et favorisons un environnement inclusif et bienveillant.</p>
                    </div>
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/1126/1126453.png" alt="Innovation" class="value-icon">
                        <h3>Innovation</h3>
                        <p>Nous encourageons la créativité et l'amélioration continue dans tous nos processus.</p>
                    </div>
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/7046/7046888.png" alt="Excellence" class="value-icon">
                        <h3>Excellence</h3>
                        <p>Nous visons l'excellence dans tout ce que nous entreprenons, avec rigueur et professionnalisme.</p>
                    </div>
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/6808/6808956.png" alt="Collaboration" class="value-icon">
                        <h3>Collaboration</h3>
                        <p>Nous croyons en la force du travail d'équipe et de la communication transparente.</p>
                    </div>
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/10929/10929932.png" alt="Développement" class="value-icon">
                        <h3>Développement</h3>
                        <p>Nous investissons dans la croissance personnelle et professionnelle de nos collaborateurs.</p>
                    </div>
                    <div class="value-card">
                        <img src="https://cdn-icons-png.flaticon.com/128/2680/2680988.png" alt="Engagement" class="value-icon">
                        <h3>Engagement</h3>
                        <p>Nous nous engageons pleinement envers nos objectifs et nos responsabilités.</p>
                    </div>
                </div>
            </section>

            <!-- Section Principes -->
            <section class="values-section">
                <div class="section-header">
                    <h2>Nos Principes d'Action</h2>
                </div>
                <div class="principles-list">
                    <div class="principle-item">
                        <div class="principle-number">1</div>
                        <div class="principle-content">
                            <h4>Communication Transparente</h4>
                            <p>Nous privilégions une communication ouverte et honnête à tous les niveaux de l'organisation.</p>
                        </div>
                    </div>
                    <div class="principle-item">
                        <div class="principle-number">2</div>
                        <div class="principle-content">
                            <h4>Équilibre Vie Professionnelle</h4>
                            <p>Nous soutenons l'équilibre entre vie professionnelle et personnelle de nos collaborateurs.</p>
                        </div>
                    </div>
                    <div class="principle-item">
                        <div class="principle-number">3</div>
                        <div class="principle-content">
                            <h4>Formation Continue</h4>
                            <p>Nous encourageons l'apprentissage permanent et le développement des compétences.</p>
                        </div>
                    </div>
                    <div class="principle-item">
                        <div class="principle-number">4</div>
                        <div class="principle-content">
                            <h4>Responsabilité Sociale</h4>
                            <p>Nous agissons de manière responsable envers notre communauté et notre environnement.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Engagement -->
            <section class="values-section">
                <div class="section-header">
                    <h2>Notre Engagement</h2>
                </div>
                <div class="engagement-card">
                    <div class="engagement-content">
                        <h3>Vers nos Collaborateurs</h3>
                        <ul>
                            <li>Offrir un environnement de travail sain et sécurisé</li>
                            <li>Reconnaître et récompenser les performances</li>
                            <li>Favoriser l'évolution de carrière</li>
                            <li>Maintenir l'équité et la diversité</li>
                        </ul>
                    </div>
                    <div class="engagement-content">
                        <h3>Vers notre Organisation</h3>
                        <ul>
                            <li>Contribuer aux objectifs stratégiques</li>
                            <li>Améliorer continuellement nos processus</li>
                            <li>Maintenir les standards de qualité</li>
                            <li>Préserver notre réputation</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Section Code de Conduite -->
            <section class="values-section">
                <div class="section-header">
                    <h2>Code de Conduite</h2>
                </div>
                <div class="conduct-grid">
                    <div class="conduct-item">
                        <h4>Confidentialité</h4>
                        <p>Respecter la confidentialité des informations sensibles et des données personnelles.</p>
                    </div>
                    <div class="conduct-item">
                        <h4>Intégrité</h4>
                        <p>Agir avec honnêteté et transparence dans toutes nos interactions professionnelles.</p>
                    </div>
                    <div class="conduct-item">
                        <h4>Diversité</h4>
                        <p>Valoriser et respecter la diversité sous toutes ses formes au sein de notre organisation.</p>
                    </div>
                    <div class="conduct-item">
                        <h4>Sécurité</h4>
                        <p>Maintenir un environnement de travail sûr et prévenir tous risques professionnels.</p>
                    </div>
                </div>
            </section>
        </div>
    </main>
  </main>
    <!-- Injections dynamiques -->
  <script>
    // Injecte le header
    fetch("../component/header-icons.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("headerContainer").innerHTML = html;
      });

    // Injecte la sidebar
    fetch("../component/sidebar-button.html")
      .then(res => res.text())
      .then(html => {
        document.getElementById("sidebarContainer").innerHTML = html;

        const buttons = document.querySelectorAll('.sidebar button');
        buttons.forEach(btn => {
          btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
          });
        });
      });
  </script>


    <script src="../js/sidebar.js"></script>
    <script src="../js/culture-valeurs.js"></script>
</body>
</html>
