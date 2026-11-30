# Projet SUTOM

## Description

Ce projet est une interface web en PHP autour du jeu SUTOM. Il contient une page d’accueil avec une grille de 42 cases, ainsi que des pages dédiées aux statistiques, à la connexion, aux paramètres et à la présentation du projet.

Le projet est encore une maquette : les pages secondaires affichent leur titre, mais la connexion, les statistiques, les paramètres et le déroulement du jeu ne sont pas implémentés. Les boutons « Commencer à jouer » et « Aide » sont présents, sans action associée. Le fichier JavaScript affiche seulement un message dans la console du navigateur.

## Installation locale avec WampServer

1. Installer et démarrer WampServer.
2. Placer le dossier du projet dans `C:\wamp64\www\sutom`.
3. Attendre que les services WampServer soient démarrés.
4. Ouvrir [http://localhost/sutom/](http://localhost/sutom/) dans un navigateur.

Les fichiers PHP sont servis par Apache via WampServer. Bootstrap et Bootstrap Icons sont chargés depuis un CDN : une connexion Internet est nécessaire pour afficher ces ressources.

## Pages présentes

- `index.php` : page d’accueil et grille de cases.
- `statistiques.php` : page Statistiques.
- `connexion.php` : page Connexion.
- `parametres.php` : page Paramètres.
- `a-propos.php` : page À propos.
- `header.php` : en-tête et menu de navigation communs.
