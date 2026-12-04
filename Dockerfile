# Étape 1 : on part d'une image Nginx très légère (un petit serveur web).
FROM nginx:alpine

# Étape 2 : on copie nos 3 fichiers dans le dossier que Nginx affiche aux visiteurs.
COPY index.html style.css script.js /usr/share/nginx/html/

# Étape 3 : on indique que le conteneur écoute sur le port 80 (le port web habituel).
EXPOSE 80