// Défi A • Le script est placé en fin de page, après le bouton.
const bouton = document.getElementById("theme");
const racine = document.documentElement;
function afficherTheme(sombre) {
  racine.dataset.bsTheme = sombre ? "dark" : "light";
  bouton.setAttribute("aria-pressed", String(sombre));
}
afficherTheme(racine.dataset.bsTheme === "dark");
bouton.addEventListener("click", () => {
  afficherTheme(racine.dataset.bsTheme !== "dark");
});
