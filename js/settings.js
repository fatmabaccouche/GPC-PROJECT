document.getElementById("privacyForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const data = {
    nom: document.getElementById("nom").value,
    email: document.getElementById("email").value,
    langue: document.getElementById("langue").value,
    analytics: document.getElementById("analytics").checked,
    emailUpdates: document.getElementById("emailUpdates").checked,
    cookies: document.getElementById("cookies").checked,
  };

  console.log("Paramètres sauvegardés :", data);
  alert("Paramètres enregistrés avec succès !");
});
