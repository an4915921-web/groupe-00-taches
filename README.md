# groupe-00-taches
# Liste de tâches

Petite application web de suivi de tâches, réalisée en HTML, CSS et JavaScript.

## Fonctionnement
- Le bouton **Ajouter** ajoute la tâche saisie (un champ vide est ignoré).
- Un clic sur une tâche la barre.
- Le compteur indique le nombre de tâches restantes.

## Équipe
| Rôle | Branche | Fichier | Nom et prénoms | Identifiant GitHub |
|---|---|---|---|---|
| M1 · HTML | feature-html | index.html | Votre Prénom Nom | an4915921-web |
| M2 · CSS | feature-css | style.css | Votre Prénom Nom | an4915921-web |
| M3 · JavaScript | feature-js | script.js | Votre Prénom Nom | an4915921-web |
| M4 · Intégration | feature-readme | README.md | Votre Prénom Nom | an4915921-web |

## État de la CI
![CI](https://github.com/an4915921-web/groupe-00-taches/actions/workflows/ci.yml/badge.svg)

## Lancer avec Docker
```bash
docker compose up -d --build
```
L'application est ensuite disponible sur http://localhost:8080.

Pour l'arrêter :
```bash
docker compose down
```