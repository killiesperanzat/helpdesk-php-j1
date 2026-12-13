### Projet : Helpdesk

### Présentation :

Helpdesk est un projet pédagogique développé en PHP dans le cadre de l’apprentissage de la programmation orientée objet. Son objectif est de simuler un système simple de gestion de tickets d’assistance informatique.

Le projet permet de créer, de modifier et de gérer des tickets d’incident, tout en mettant en pratique plusieurs concepts fondamentaux de la programmation orientée objet en PHP : les classes, les objets, l’encapsulation, les constantes, les méthodes statiques, les objets valeur (Value Objects), les propriétés `readonly` et la gestion des dates.

### Prérequis techniques utilisés :

- PHP 8.4.28
- Terminal/PowerShell
- VS Code comme éditeur de code

Version de PHP utilisée : 8.4.28

### Commande pour exécuter le projet :

Mon terminal et Wamp n’étant pas installés au même endroit, j’ai utilisé le terminal de vs code avec la commande/chemin suivante : 
PS C:\wamp64\www\healpdesk

Et pour la page web avec Wamp :
localhost/helpdesk

pour MySQL
user : 'root'
password : ''

# ----------- Jour 1 -----------

### Fonctionnalités disponibles (inclus les partis complémentaire et avancé)

Gestion des tickets

- Création de tickets
- Affichage des informations d’un ticket
- Modification du titre
- Modification de la priorité
- Fermeture d’un ticket
- Gestion de la date de création
- Formatage de la date de création

Encapsulation

- Propriétés privées
- Méthodes d’accès (getters)
- Contrôle des modifications via des méthodes métier

Priorités

- Value Object `Priority`
- Validation des priorités autorisées :
    - basse
    - normale
    - haute
    - critique
- Comparaison des priorités avec la méthode `equals()`

Configuration

- Utilisation de constantes de classe dans `HelpdeskConfig`
- Nom de l’application
- Nombre maximal de tickets
- Priorité par défaut

Validation

- Validation des adresses e-mail via la classe `EmailValidator`
- Utilisation de méthodes statiques

Gestion des ordinateurs

- Création d’objets `Computer`
- Vérification de leur état opérationnel
- Mise hors service d’un ordinateur
- Gestion des dates d’achat avec `DateTimeImmutable`

Sécurité des données

- Utilisation de propriétés `readonly`
- Protection de l’identifiant des tickets après leur création

### Tests disponibles et mode d'exécution

Les tests sont disponibles dans le dossier `tests` et sont les suivants :

- test-ticket.php
- test-ticket-list.php
- test-created-at.php
- test-readonly.php 
- test-priority.php 
- test-computer.php 
- test-config.php 
- test-email.php 

Exécuter un test avec la commande :
exemple : php tests/test-ticket.php

### Difficultés rencontrées

Plusieurs difficultés ont été rencontrées avant et pendant le développement :

- Compréhension de l’installation, qui concernait Linux et non une page web (Wamp et localhost), ainsi que des difficultés à installer les outils et à savoir où placer le dossier du TP.
- Mise en place de l’encapsulation et utilisation des getters. Les modifications apportées à l’ensemble du code m’ont fait perdre le fil des lignes et des fichiers.
- Mise en œuvre des propriétés `readonly`.
- Résolution d’erreurs de syntaxe et de typage lors des différents tests.

Difficultés à suivre les critères d’évaluation et à effectuer des commits réguliers. Git est encore nouveau pour moi et je n’ai pas l’habitude de faire des commits au fur et à mesure, ce qui a compliqué le suivi du travail. J'ai l'habitude de commit des projets finis. J’ai passé une heure à tout installer en cours et je n’ai pu avancer que jusqu’à la partie 1, activité 3. Pour rendre le travail dans les délais, j’ai travaillé chez moi de 18 h à 1h du matin. Enfin, le cours manquait de petits exemples pour le TP,  j’ai donc dû faire des recherches sur Internet.

# ----------- Jour 2 -----------

### Fonctionnalités réalisées

- Création d'une classe abstraite `User`.
- Création des classes `Client` et `Technician` héritant de `User`.
- Mise en place des relations entre les tickets, les clients, les techniciens et les commentaires.
- Utilisation d'interfaces pour les notifications.
- Mise en œuvre du polymorphisme avec les différents types de notifications.
- Ajout de méthodes spécifiques selon le rôle des utilisateurs.

### Tests disponibles et mode d'exécution

Les tests sont disponibles dans le dossier `tests` et sont les suivants :

- test-relations.php
- test-heritage.php
- test-notification.php
- test-polymorphe.php 

Exécuter un test avec la commande :
exemple : php tests/test-heritage.php

### Difficultés rencontrées
Erreurs de syntaxe et modification long terme du meme projet 


# ----------- Jour 3 -----------

### Fonctionnalités réalisées

Réorganisation des anciens dossiers du projet
Création des dossiers :
- Repositories avec à l'interieur
- Services
- Controllers
- Exceptions
- Déplacement et organisation des classes métier dans Entite.

- Installation composer avec test effectuer
- Modification Index.php

### Tests disponibles et mode d'exécution

Les tests sont disponibles dans le dossier `tests` et sont les suivants :

- test-repository.php
- TicketServiceTest.php
- test-controller.php
- heritage (modification des require_once, verification du fonctionnement de composer)
- public/index.php (modification des require_once,)

Exécuter un test avec la commande :
exemple : php tests/test-repository.php

### Difficultés rencontrées
Erreurs de syntaxe et modification long terme du meme projet 

# ----------- Jour 4 -----------

### Commande pour exécuter le projet :
Site :
localhost/helpdesk/site/connexion.php
Redirection vers : localhost/helpdesk/site/formulaire-ticket.php

Connexion test :
email = test@example.com
password = Test1234!

### Fonctionnalités réalisées

- schéma sql
- connexion PDO
- Ticket repository
- Ticket Service
- User repository

### Tests disponibles et mode d'exécution

Les tests sont disponibles dans le dossier `tests` et sont les suivants :

- test-auth.php
- test-session.php
- test-ticket-repository.php
- test-ticket-service.php
- test-user-repository.php

Exécuter un test avec la commande :
exemple : php tests/test-auth.php

### Difficultés rencontrées
Erreurs de syntaxe et modification long terme du meme projet et TP beaucoup trop long on se perd facilement j'ai un peu abondonnée un moment, ce que je n'ai pas pu faire : les jetons CSRF, les utilisateurs user technicien et administrateu et une déconnexion

# ----------- Jour 5 -----------

### Commande pour exécuter le projet :
Site :
localhost/helpdesk/site/connexion.php
Redirection vers : localhost/helpdesk/site/formulaire-ticket.php

Connexion test :
email = test@example.com
password = Test1234!

### Fonctionnalités réalisées

- recette-j5.md

### Difficultés rencontrées
Erreurs de syntaxe et modification à long terme du même projet. 

Le TP est bien, mais les consignes ne sont pas assez explicites : j’ai l’impression qu’il faut déjà avoir fait du PHP alors qu’on débute. Le projet est aussi très lourd à réaliser en une semaine, même avec deux jours de travail. Honnêtement, j’ai abandonné vers la fin du TP4, au début du TP5. J’ai oublié beaucoup de choses qui n’étaient pas précisées dans le TP, et probablement pas non plus dans le cours. Je trouvais que tout était assez mélangé et je ne m’y retrouvais pas du tout ; ça me prenait des heures. C’était un peu décourageant…

Il y avait aussi le fait que la suite du TP se trouvait dans le TP suivant ou dans les parties complémentaires ou avancées (non obligatoires pour le rendu), que je trouvais mieux expliquées et utiles pour poser les bases du TP suivant…