# TP_Hotel

Application web de gestion des étudiants développée en PHP et MySQL.

## Description

Ce projet permet de gérer les étudiants à travers une interface simple et sécurisée avec :

- inscription d’un utilisateur
- connexion et déconnexion
- ajout d’un étudiant
- affichage de la liste des étudiants
- affichage détaillé d’un étudiant
- modification d’un étudiant
- suppression d’un étudiant

## Technologies utilisées

- PHP
- MySQL
- PDO
- HTML
- CSS
- Bootstrap
- JavaScript

## Fonctionnalités

- Authentification avec session
- Protection des pages par connexion
- Gestion CRUD complète des étudiants
- Requêtes préparées pour sécuriser la base de données
- Validation côté front-end et back-end
- Interface responsive avec Bootstrap

## Structure du projet

- acceuill.php : page principale avec formulaire et liste des étudiants
- afficher.php : affichage détaillé d’un étudiant
- auth.php : vérification de la session utilisateur
- conn.php : connexion à la base de données
- delete.php : suppression d’un étudiant
- inscription.php : création de compte utilisateur
- insert.php : ajout d’un étudiant
- login.php : page de connexion
- logout.php : déconnexion de l’utilisateur
- modifier.php : formulaire de modification
- update.php : mise à jour des données

## Prérequis

- PHP 8 ou plus
- MySQL
- XAMPP ou WAMP
- Navigateur web

## Installation

1. Copier le projet dans le dossier du serveur local.
2. Importer la base de données dans MySQL.
3. Vérifier les paramètres de connexion dans `conn.php`.
4. Lancer Apache et MySQL depuis XAMPP.
5. Ouvrir le projet dans le navigateur.

## Sécurité

- Mot de passe stocké sous forme hashée
- Utilisation de PDO et des requêtes préparées
- Contrôle d’accès via session

## Auteur

Projet réalisé par Zouhair El Hadnaoui.