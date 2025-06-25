<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour des actualités RH</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 1000px; 
            margin: 20px auto; 
            padding: 20px; 
            background: #f5f7fa;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #244e92; text-align: center; }
        .btn {
            background: #244e92;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 10px 5px;
            font-size: 16px;
        }
        .btn:hover { background: #173d8e; }
        .output {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            white-space: pre-wrap;
            max-height: 400px;
            overflow-y: auto;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .stat-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #244e92;
        }
        .stat-number { font-size: 24px; font-weight: bold; color: #244e92; }
        .stat-label { color: #666; font-size: 14px; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Mise à jour des actualités RH</h1>
        
        <div style="text-align: center; margin: 30px 0;">
            <button class="btn" onclick="updateNews('all')">🌍 Mise à jour complète</button>
            <button class="btn" onclick="updateNews('international')">🌐 Actualités internationales</button>
            <button class="btn" onclick="updateNews('french')">🇫🇷 Actualités françaises</button>
            <button class="btn" onclick="showStats()">📊 Statistiques</button>
        </div>
        
        <div id="output" class="output" style="display: none;"></div>
        <div id="stats" class="stats" style="display: none;"></div>
    </div>

    <script>
        function updateNews(type) {
            const output = document.getElementById('output');
            const stats = document.getElementById('stats');
            
            output.style.display = 'block';
            stats.style.display = 'none';
            output.innerHTML = '🔄 Démarrage de la mise à jour...\n';
            
            let url = '';
            switch(type) {
                case 'all':
                    url = '../cron/daily_update.php';
                    break;
                case 'international':
                    url = '../cron/fetch_hr_news.php';
                    break;
                case 'french':
                    url = '../cron/fetch_french_hr_news.php';
                    break;
            }
            
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    output.innerHTML = data;
                    output.scrollTop = output.scrollHeight;
                })
                .catch(error => {
                    output.innerHTML = '❌ Erreur: ' + error.message;
                });
        }
        
        function showStats() {
            const output = document.getElementById('output');
            const stats = document.getElementById('stats');
            
            output.style.display = 'none';
            stats.style.display = 'grid';
            stats.innerHTML = '🔄 Chargement des statistiques...';
            
            fetch('../api/get_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = '';
                        Object.entries(data.stats).forEach(([key, value]) => {
                            html += `
                                <div class="stat-card">
                                    <div class="stat-number">${value}</div>
                                    <div class="stat-label">${key}</div>
                                </div>
                            `;
                        });
                        stats.innerHTML = html;
                    } else {
                        stats.innerHTML = '<div class="error">Erreur lors du chargement des statistiques</div>';
                    }
                })
                .catch(error => {
                    stats.innerHTML = '<div class="error">Erreur: ' + error.message + '</div>';
                });
        }
        
        // Charger les stats au démarrage
        showStats();
    </script>
</body>
</html>

<?php
// Si appelé directement, exécuter la mise à jour
if (isset($_GET['action'])) {
    header('Content-Type: text/plain');
    
    switch($_GET['action']) {
        case 'all':
            include '../cron/daily_update.php';
            break;
        case 'international':
            include '../cron/fetch_hr_news.php';
            break;
        case 'french':
            include '../cron/fetch_french_hr_news.php';
            break;
    }
    exit;
}
?>
