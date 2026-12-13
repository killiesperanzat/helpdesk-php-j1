# Fiche de recette — Helpdesk

- Projet : Helpdesk – Gestion des tickets
- Date de recette : [13/12/2026]
- Testeur : test test
- Environnement : [local / serveur]
- URL de l’application : http://localhost/helpdesk/site/connexion.php
- Base de données : helpdesk
- Statuts utilisés : PASS

---

## 1. Préparation de l’environnement

### Prérequis

- PHP : 8.4.28
-  MySQL (127.0.0.1 via TCP/IP) version : 9.7.4
- Serveur utilisé : Apache/2.4.71 (Win64) PHP/8.4.28 mod_fcgid/2.3.10-dev
- Navigateur : Edge 154.0.4258.37
- Dépendances installées : non ?

### Installation et démarrage

Commandes exécutées :

```bash
git clone https://github.com/killiesperanzat/helpdesk-php-j1
cd helpdesk
composer install
```

Nom de la base : helpdesk
Hôte : localhost
Utilisateur : root@localhost
Port : UTF-8 Unicode (utf8mb4)

### Commande de démarrage :
http://localhost/helpdesk/site/connexion.php ?

### Résultat du démarrage :
Affichage de la page de connexion ?

## 2. Vérification 

connexion avec les identifiant :
email = test@example.com
password = Test1234!

Rediriger vers la page formulaire de création d'un ticket 

## 3. Pages et actions disponibles 
Malheureusement je n'ai pas relier avec index.php donc il se peut que malnuellement il faut taper l'url : localhost/helpdesk/public/index.php

Page ou action	            URL ou route	                                Accessible	Fonction vérifiée
Accueil	                    localhost/helpdesk/public/index.php             Oui	        Affichage de l'application
Liste des tickets	        localhost/helpdesk/public/index.php	            Oui         Affichage des tickets
Création d'un ticket	    localhost/helpdesk/site/formulaire-ticket.php   Oui         Formulaire de création
Détail d'un ticket	        localhost/helpdesk/public/index.php             Oui	        Affichage d'un ticket
Modification d'un ticket	localhost/helpdesk/public/index.php             Oui	        Modification des données
Suppression d'un ticket	    ???                                             Non ?	    Suppression du ticket
Changement de statut	    localhost/helpdesk/public/index.php	            Oui         Modification du statut
Page protégée	            ???	                                            Oui	        Contrôle d'accès

## 4. Données de test
Utilisateur de test
Nom : Test
Prénom : Recette
Email : recette@example.test
Identifiant : 7

exemple effacer après test

- REC-01
localhost/helpdesk        
localhost/helpdesk/site/connexion.php      
localhost/helpdesk/public/index.php 

- REC-02
localhost/helpdesk/public/index.php 

- REC-03
- REC-04
- REC-05
- REC-06
- REC-07
- REC-08