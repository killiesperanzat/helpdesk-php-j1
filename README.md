### Projet : Helpdesk

### Présentation :

Helpdesk est un projet pédagogique développé en PHP dans le cadre de l’apprentissage de la programmation orientée objet. Son objectif est de simuler un système simple de gestion de tickets d’assistance informatique.

Le projet permet de créer, de modifier et de gérer des tickets d’incident, tout en mettant en pratique plusieurs concepts fondamentaux de la programmation orientée objet en PHP : les classes, les objets, l’encapsulation, les constantes, les méthodes statiques, les objets valeur (Value Objects), les propriétés `readonly` et la gestion des dates.

### Prérequis techniques utilisés :

- PHP 8.4.28
- Terminal/PowerShell
- VS Code comme éditeur de code

Version de PHP utilisée : 8.4

### Commande pour exécuter le projet :

Mon terminal et Wamp n’étant pas installés au même endroit, j’ai utilisé PowerShell avec la commande suivante : `C:\\wamp64\\bin\\php\\php8.4.28\\php.exe index.php`

### Fonctionnalités disponibles :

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

### Difficultés rencontrées

Plusieurs difficultés ont été rencontrées avant et pendant le développement :

- Compréhension de l’installation, qui concernait Linux et non une page web (Wamp et localhost), ainsi que des difficultés à installer les outils et à savoir où placer le dossier du TP.
- Compréhension du fonctionnement des constructeurs et de l’instanciation des objets.
- Compréhension de la différence entre les propriétés publiques et privées, ainsi que de leur utilisation dans le code.
- Mise en place de l’encapsulation et utilisation des getters. Les modifications apportées à l’ensemble du code m’ont fait perdre le fil des lignes et des fichiers.
- Compréhension du passage d’une priorité représentée par une chaîne de caractères à un objet `Priority` mais aussi `newPriority` et les `get()`.
- Mise en œuvre des propriétés `readonly`.
- Résolution d’erreurs de syntaxe et de typage lors des différents tests.

Difficultés à suivre les critères d’évaluation et à effectuer des commits réguliers. Git est encore nouveau pour moi et je n’ai pas l’habitude de faire des commits au fur et à mesure, ce qui a compliqué le suivi du travail. J'ai l'habitude de commit des projets finis. J’ai passé une heure à tout installer en cours et je n’ai pu avancer que jusqu’à la partie 1, activité 3. Pour rendre le travail dans les délais, j’ai travaillé chez moi de 18 h à 1h du matin. Enfin, le cours manquait de petits exemples pour le TP,  j’ai donc dû faire des recherches sur Internet.