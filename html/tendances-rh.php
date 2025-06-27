<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tendances RH - RH GPC</title>
    <link rel="stylesheet" href="../css/tendances-rh.css">
    <link rel="stylesheet" href="../css/sidebar.css">

  <!-- Styles pour la modal des articles -->
  
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div id="sidebarContainer"></div>
    </aside>

    <!--  content -->
    <main class="main">
        <header id="headerContainer"></header>

        <main class="app-container">
            <header class="app-header">
                <h1>Tendances RH</h1>
                <div class="actions">
                    <div class="update-info">
                        <span id="lastUpdate">Dernière mise à jour: Chargement...</span>
                        <button class="btn-refresh" onclick="if(typeof forceUpdate === 'function') forceUpdate(); else console.log('forceUpdate non disponible');" title="Forcer la mise à jour">
                            <img src="../assets/img/synch.png" alt="Actualiser" style="width: 16px; height: 16px;">
                        </button>
                    </div>
                </div>
            </header>

            <!-- Citation/Statistique du jour -->
            <div class="inspiration-section">
                <div class="inspiration-card" id="inspirationCard">
                    <div class="inspiration-icon">
                        <img src="https://cdn-icons-png.flaticon.com/128/7966/7966941.png" alt="Inspiration">
                    </div>
                    <div class="inspiration-content">
                        <blockquote id="inspirationText">
                            "85% des emplois de 2030 n'existent pas encore aujourd'hui"
                        </blockquote>
                        <cite id="inspirationSource">- World Economic Forum</cite>
                    </div>
                </div>
            </div>

            <!-- Grille principale -->
            <div class="content-grid">
                <!-- Articles récents RH -->
                <section class="content-section articles-section">
                    <div class="section-header">
                        <h2>Articles Récents RH</h2>
                        <button class="refresh-btn" id="refreshArticles" title="Actualiser">
                            <img src="../assets/img/synch.png" alt="Actualiser">
                        </button>
                    </div>
                    <div class="articles-container" id="articlesContainer">
                        <div class="loading" id="articlesLoading">
                            <div class="spinner"></div>
                            <p>Chargement des articles...</p>
                        </div>
                        <!-- Articles seront chargés dynamiquement -->
                    </div>
                </section>



                <!-- Mises à jour juridiques -->
                <section class="content-section legal-section">
                    <div class="section-header">
                        <h2>Mises à Jour Juridiques</h2>
                    </div>
                    <div class="legal-container">
                        <div class="loading">
                            <div class="spinner"></div>
                            <p>Chargement des mises à jour juridiques...</p>
                        </div>
                    </div>
                </section>

                <!-- Tendances du moment -->
                <section class="content-section trends-section">
                    <div class="section-header">
                        <h2>Tendances du Moment</h2>
                    </div>
                    <div class="trends-container">
                        <div class="loading">
                            <div class="spinner"></div>
                            <p>Chargement des tendances...</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Injections dynamiques -->
    <script>
    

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
    <script src="../js/tendances-rh-simple.js"></script>

    <!-- Test de fonctionnement -->
    <script>
        // Vérifier que les fonctions sont disponibles après chargement
        setTimeout(() => {
            console.log('Test des fonctions juridiques:');
            console.log('showLegalDetails:', typeof window.showLegalDetails);
            console.log('closeLegalModal:', typeof window.closeLegalModal);

            // Ajouter un test global accessible
            window.testLegalModal = function() {
                if (window.showLegalDetails) {
                    window.showLegalDetails(0);
                } else {
                    alert('Fonction showLegalDetails non disponible');
                }
            };
        }, 1000);
    </script>
</body>
</html>
po
