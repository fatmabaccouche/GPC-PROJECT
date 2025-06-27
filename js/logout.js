console.log("logout.js chargé");

document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM ready");

    const logoutBtn = document.querySelector(".Btn");
    if (!logoutBtn) {
        console.error("Bouton .Btn non trouvé !");
        return;
    }
    console.log("Bouton trouvé", logoutBtn);

    logoutBtn.addEventListener("click", function () {
        console.log("Bouton cliqué");
        alert("Le bouton fonctionne !");
    });
});
