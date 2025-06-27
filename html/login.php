<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Créer un compte - GPC RH</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(135deg, #1f39a8 0%, #2579cc 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .register-container {
      background: white;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
      max-width: 400px;
      width: 100%;
    }

    h2 {
      text-align: center;
      color: #1f2d5a;
      margin-bottom: 30px;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group input {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .submit-btn {
      width: 100%;
      padding: 12px;
      background: #1f39a8;
      color: white;
      border: none;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .submit-btn:hover {
      background: #1231ad;
    }

    .link {
      margin-top: 15px;
      text-align: center;
    }

    .link a {
      color: #1f39a8;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Créer un compte RH</h2>
    <form onsubmit="registerUser(event)">
      <div class="input-group">
        <input type="text" id="nom" placeholder="Nom complet" required />
      </div>
      <div class="input-group">
        <input type="email" id="email" placeholder="Adresse e-mail" required />
      </div>
      <div class="input-group">
        <input type="password" id="password" placeholder="Mot de passe" required />
      </div>
      <button type="submit" class="submit-btn">S'inscrire</button>
    </form>
    <div class="link">
      <p>Déjà un compte ? <a href="../html/index.php">Se connecter</a></p>
    </div>
  </div>

  <script>
    async function registerUser(event) {
      event.preventDefault();


      const nom = document.getElementById('nom').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;

      if (!nom || !email || !password) {
        alert('Veuillez remplir tous les champs.');
        return;
      }

      try {
        const response = await fetch('../php/register.php', {

          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ nom, email, password })
        });

        const result = await response.json();

        if (result.success) {
          alert('Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
          window.location.href = '../html/welcome.html';
        } else {
          alert(result.message);
        }
      } catch (error) {
        alert('Erreur lors de la création du compte.');
        console.error(error);
      }
    }
  </script>
</body>
</html>
