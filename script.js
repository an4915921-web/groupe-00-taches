const champ = document.getElementById("nouvelle-tache");
const bouton = document.getElementById("btn-ajouter");
const ul = document.getElementById("liste-taches");
const compteur = document.getElementById("compteur");

function mettreAJourCompteur() {
  const n = ul.querySelectorAll("li:not(.terminee)").length;
  compteur.textContent = n + " tâche(s) restante(s)";
}