const reference = new URLSearchParams(window.location.search).get("ref");
const choix = document.getElementById("equipement");

for (const option of choix.options) {
    if (option.value === reference && !option.disabled) {
        choix.value = reference;
    }
}

const formulaire = document.querySelector("form");
const sortie = document.getElementById("date_sortie");
const retour = document.getElementById("date_retour");
const message = document.getElementById("message");

formulaire.addEventListener("input", function () {
    retour.min = sortie.value;
    message.hidden = true;
});

formulaire.addEventListener("submit", function (event) {
    event.preventDefault();
    message.hidden = false;
});