async function accessPortal(event) {
    event.preventDefault();

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    if (!email || !password) {
        alert('Veuillez remplir tous les champs.');
        return;
    }

    try {
        const response = await fetch('../php/check_login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });

        if (!response.ok) {
            throw new Error('Erreur HTTP ' + response.status);
        }

        const text = await response.text();

        try {
            const result = JSON.parse(text);
            if (result.success) {
                alert('Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
                window.location.href = '../html/acceuil.php';
            } else {
                alert(result.message);
            }
        } catch (e) {
            console.error("Réponse non valide :", text);
            alert("Erreur serveur : réponse inattendue.");
        }


        if (result.success) {
            const container = document.querySelector('.welcome-container');
            container.style.transform = 'scale(0.95)';
            container.style.opacity = '0.8';

            setTimeout(() => {
                window.location.href = '../html/acceuil.php';
            }, 300);
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error(error);
        alert('Erreur lors de la tentative de connexion.');
    }
}

function createAccount() {
    window.location.href = '../html/login.php';
}

window.addEventListener('load', () => {
    const elements = document.querySelectorAll('.welcome-container > *');
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        setTimeout(() => {
            element.style.transition = 'all 0.6s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 200 + 800);
    });
});
