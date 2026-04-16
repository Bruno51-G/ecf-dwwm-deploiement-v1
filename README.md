# Workflow GitHub & Dockerisation

## Contexte 

Vous devez intervenir sur une application PHP existante pour documenter le projet et préparer son déploiement via Docker. L'application est une petite API en lecture seule.

- Le [Dockerfile](./Dockerfile) est situé à la racine du dépôt
- L'application est située dans le répertoire [src](./src/) du dépôt.

**Lancement rapide de l'API pour la tester :** 
1. `cd ./src`
2. `php -S localhost:80`
3. [http://localhost](http://localhost) Pour afficher tous les éléments
4. [http://localhost/?id=1](http://localhost/?id=1) Pour afficher 1 seul élément (id valides = 1 ou 2 ou 3)

---


## Objectifs 

1.  **Documentation :** Rédiger un README complet.
2.  **Workflow Git :** Utiliser le système de Fork et de Pull Request (PR).
3.  **Conteneurisation :** Expliquer comment exécuter un Dockerfile fonctionnel.

---

## Étape 1: Fork et Setup

1.  **Forkez** ce dépôt sur votre compte personnel.
2.  **Clonez** votre fork localement.
3.  **Créez** une branche de travail nommée `update-nom-prenom`.

---

## Étape 2 : Rédaction du README.md
Compléter le fichier [./src/README.md](./src/README.md). 

Il doit obligatoirement contenir :
* **Nom** du projet, **auteurs** (dont vous meme) et **description**.
* Liste des **fonctionnalités**.
* **Stack** Technique
* **Environnement** d'exécution
* Guide d'**installation locale** (avec ET sans Docker).
* Erreurs d'installation et/ou d'exécution possibles

---

## Étape 3 : Pull Request

1.  Committez vos changements avec un message explicite.
2.  Poussez vos modifications sur votre fork.
3.  Ouvrez une **Pull Request** depuis votre branche de travail vers la branche `develop` du dépôt d'origine.

---

## Étape 4 : Dockerisation

Le fichier `Dockerfile` est déjà présent à la racine du dépôt.

---

## Critères de réussite

L'évaluation sera validée une fois que :
1.  La **Pull Request** est ouverte sur le dépôt principal et pointe vers la branche develop.
2.  Le **README.md** est propre et bien formaté en Markdown.
3.  Le contenu est clair, sans (trop de) fautes.



### Critères Éliminatoires

* **Modification non autorisée du code source :** 
    * Le code de l'application ne doit en aucun cas être modifié ou commenté. 

* **Modification non autorisée du Dockerfile :**
    * Le contenu du fichier Dockerfile ne doit en aucun cas être modifié ou commenté. 
* **README vide ou non formaté :**
    * Un fichier `README.md` qui ne contient que le titre ou qui est resté à l'état brut (sans balises Markdown pour les blocs de code ou les titres) est considéré comme un travail non rendu, la documentation étant le pilier de la collaboration.
* **Workflow Git non respecté :**
    * Pousser les modifications directement sur la branche `main` du fork sans passer par une branche de travail (`feature-branch`), ou ne pas ouvrir de Pull Request vers le dépôt d'origine.


### Critères supplémentaires à considérer

*Ces critères ne sont pas éliminatoires mais auront un poids significatif lors de la correction.*

* **Fichiers sensibles ou inutiles committés :**
    * Présence de dossiers de configuration locale (.vscode/settings), de fichiers temporaires ou de `.DS_Store` dans la Pull Request (compléter le `.gitignore` si besoin).
    * Présence de fichiers inutiles pour le projet.
