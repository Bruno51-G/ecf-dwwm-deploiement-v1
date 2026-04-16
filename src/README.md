# Nom : MICRO API (readonly)

- Version : 1.3.17
- Auteur: Marcel Dubizou, Katniss Everdeen

## Description des fonctionnalités

MICRO API (readonly) est une application qui affiche en format json une liste de chose à faire.

### Fonctionnalités principales

- Page principal (url: localhost) affichage en format json des différente chose à faire.

- Autre page (url: localhost/?id=(numéro de l'id)) affiche en format json la tâche correspondante à l'id.

- Nothing to display: message d'erreur si l'id spécifier ne correspond à aucune id du fichier json.


## Stack Technique

* **Backend : PHP 8.4, Json 
* **Serveur : Apache HTTP Server 2.4

## Environnement d'exécution

Ce projet nécessite un environnement compatible avec les spécifications suivantes :

Apache HTTP Server 2.4


## Installation & Démarrage

- Ouvrir une invite de commande comme par exemple powershell
    Se placer au bon endroit dans le fichier en tapant : cd ./src
    Taper la commande -S localhost:80 pour lancer le serveur web intégré à PHP en local.

- Dans un navigateur taper dans la barre d'adresse l'url : localhost pour afficher la liste de chose à faire en format json
    Vous pouvez afficher une seul chose à faire en précisant l'id dans l'url ex : (localhost/?id=1)


## Installetion de Dockerfile

- Il faut s'assurer que Docker soit installé sur votre ordinateur, si besoin installer DockerDesktop
    Installer un fichier Dockerfile à la racine de votre projet dans un .src avec les fichiers comme index.php

- Construire l'image


