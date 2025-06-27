<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bienvenue - GPC RH</title>
    <link rel="stylesheet" href="../css/welcome.css" />
</head>
<body>
    <div class="decorative-elements">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="welcome-container">
        <div class="logo-container">
            <div class="logo">
                <img src="../assets/img/gpc.png" alt="Logo GPC" />
            </div>
        </div>

        <h1 class="welcome-title">Bienvenue dans votre espace RH</h1>
        <p class="welcome-subtitle">
            Gérez efficacement vos ressources humaines avec notre plateforme intégrée.<br />
            Accédez à tous vos outils de gestion du personnel en un seul endroit.
        </p>

        <form class="login-form" onsubmit="accessPortal(event)">
            <div class="input-group">
                <input type="email" id="email" placeholder="Adresse e-mail" required />
            </div>
            <div class="input-group">
                <input type="password" id="password" placeholder="Mot de passe" required />
            </div>
            <button type="submit" class="access-button">Accéder au portail</button>
        </form>

        <div class="signup-link">
            <p>Vous n'avez pas de compte ? <a href="#" onclick="createAccount()">Créer un compte</a></p>
        </div>
    </div>

    <script src="../js/welcome.js"></script>
</body>
</html>
