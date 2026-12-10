# Bilan Jour 3

## 1. Quelle est la différence entre une entité et un repository ?

Une entité représente une donnée métier de l'application, comme un Ticket ou un User. Un repository sert à stocker, rechercher, modifier ou supprimer ces objets.

## 2. Pourquoi le service ne doit-il pas contenir de SQL ?

Le service doit contenir uniquement les règles métier. La gestion des données doit être réalisée par le repository afin de séparer les responsabilités.

## 3. Quel est le rôle du contrôleur ?

Le contrôleur reçoit les demandes et appelle le service pour exécuter les actions nécessaires. Il sert d'intermédiaire entre l'utilisateur et l'application.

## 4. Pourquoi le service dépend-il d’une interface ?

Le service dépend d'une interface pour rester indépendant de l'implémentation utilisée. Il peut ainsi fonctionner avec différents repositories sans être modifié.

## 5. Quel avantage apporte l’injection de dépendances ?

L'injection de dépendances permet de fournir les objets nécessaires à une classe sans les créer directement à l'intérieur. Cela améliore la flexibilité et facilite les tests.

## 6. Quelle difficulté avez-vous rencontrée aujourd’hui ?

La principale difficulté rencontrée a été la mise en place des namespaces, des chemins de fichiers et l'organisation des différentes couches de l'application.

## 7. Quelle amélioration proposeriez-vous pour la prochaine version du Helpdesk ?

Il serait intéressant d'ajouter une interface graphique, la gestion des utilisateurs avec authentification et une base de données afin de conserver les tickets de manière permanente.