// Petites améliorations côté client pour Info Actu

document.addEventListener("DOMContentLoaded", function () {
    // Compteur de caractères restants sur le champ "nom de rubrique" (max 20)
    const champLibelle = document.getElementById("libelle");
    if (champLibelle) {
        const compteur = document.createElement("small");
        compteur.className = "compteur-caracteres";
        champLibelle.insertAdjacentElement("afterend", compteur);

        const majCompteur = function () {
            const restant = 20 - champLibelle.value.length;
            compteur.textContent = restant + " caractère(s) restant(s)";
        };
        champLibelle.addEventListener("input", majCompteur);
        majCompteur();
    }
});
