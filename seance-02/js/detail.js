const reference = new URLSearchParams(location.search).get("ref");
const fiches = Array.from(document.querySelectorAll("article"));
const fiche = fiches.find(element => element.id === reference) || fiches[0];

for (const element of fiches) {
  element.hidden = element !== fiche;
}
document.title = fiche.querySelector("h2").textContent + " | Prêt de matériel";
