# Utilisation de l'image officielle PHP avec Apache
FROM php:8.4-apache

# Définition du répertoire de travail dans le conteneur
WORKDIR /var/www/html

# Copie des fichiers du projet (index.php et data.json) dans le conteneur
COPY ./src/ /var/www/html/

# Exposition du port 80 (port par défaut d'Apache)
EXPOSE 80

# Apache se lance automatiquement avec cette image, 
# aucune commande CMD supplémentaire n'est strictement nécessaire.
