<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tendances RH - RH GPC</title>
    <link rel="stylesheet" href="../css/tendances-rh.css">
    <link rel="stylesheet" href="../css/sidebar.css">

  <!-- Styles pour la modal des articles -->
  <style>
    .article-modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .article-modal.show {
      opacity: 1;
      visibility: visible;
    }

    .modal-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      cursor: pointer;
    }

    .modal-content {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      border-radius: 15px;
      max-width: 600px;
      width: 90%;
      max-height: 80vh;
      overflow-y: auto;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 25px 15px;
      border-bottom: 1px solid #eee;
    }

    .modal-source {
      background: #244e92;
      color: white;
      padding: 5px 12px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #666;
      padding: 5px;
      border-radius: 50%;
      width: 35px;
      height: 35px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close:hover {
      background: #f5f5f5;
      color: #333;
    }

    .modal-body {
      padding: 20px 25px 25px;
    }

    .modal-body h2 {
      margin: 0 0 15px 0;
      color: #333;
      font-size: 22px;
      line-height: 1.3;
    }

    .modal-meta {
      margin-bottom: 20px;
    }

    .modal-date {
      color: #666;
      font-size: 14px;
    }

    .modal-description {
      color: #555;
      line-height: 1.6;
      margin-bottom: 25px;
    }

    .modal-actions {
      text-align: center;
    }

    .btn-details, .btn-read {
      padding: 8px 16px;
      border-radius: 20px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      margin: 0 5px;
      transition: all 0.2s ease;
    }

    .btn-details {
      background: #e0e7ff;
      color: #244e92;
    }

    .btn-details:hover {
      background: #c7d2fe;
    }

    .btn-read {
      background: #244e92;
      color: white;
    }

    .btn-read:hover {
      background: #173d8e;
    }

    .btn-read.disabled {
      background: #ccc !important;
      color: #666 !important;
      cursor: not-allowed !important;
    }

    .btn-read.disabled:hover {
      background: #ccc !important;
    }

    /* Styles pour les mises à jour juridiques urgentes */
    .legal-item.urgent {
      border-left: 4px solid #dc3545;
      background: #fff5f5;
    }

    .legal-item.urgent .legal-content h3 {
      color: #dc3545;
    }
  </style>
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
