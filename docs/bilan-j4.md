# Bilan Jour 4

## 1. Quelle est la différence entre une entité et un repository?

Une entité représente un objet métier de l’application, comme un utilisateur ou un ticket. Elle contient ses informations et parfois ses règles. Un repository sert à récupérer, enregistrer, modifier ou supprimer les données de cette entité dans la base de données.

## 2. Pourquoi les requêtes SQL ne doivent-elles pas être placées directement dans les contrôleurs?

Les requêtes SQL ne doivent pas être placées directement dans les contrôleurs afin de séparer les responsabilités. Le contrôleur gère la requête reçue et le repository gère l’accès à la base de données. Cela rend le code plus clair, réutilisable et plus facile à tester.

## 3. Quel est le rôle de PDO dans l’application?

PDO permet à PHP de communiquer avec la base de données. Il permet d’établir une connexion, d’exécuter des requêtes SQL, d’utiliser des requêtes préparées, de récupérer des résultats et de gérer des transactions.

## 4. Quelle différence existe entre une requête préparée et une requête SQL construite par concaténation?

Une requête préparée sépare la commande SQL des données fournies par l’utilisateur. Elle protège contre les injections SQL. Une requête construite par concaténation ajoute directement les données dans la requête, ce qui peut permettre à un utilisateur malveillant de modifier son fonctionnement.

## 5. Pourquoi utiliser une clé étrangère entre users et tickets?

Une clé étrangère entre users et tickets permet d’associer chaque ticket à l’utilisateur qui l’a créé. Elle garantit qu’un ticket est lié à un utilisateur existant et permet de contrôler les droits d’accès aux tickets.

## 6. Quelle différence existe entre un mot de passe en clair et un mot de passe haché?

Un mot de passe en clair est enregistré exactement comme il a été saisi. Il peut donc être lu directement en cas de fuite de la base de données. Un mot de passe haché est transformé en une valeur illisible qui ne permet pas de retrouver directement le mot de passe original.

## 7. À quoi servent password_hash() et password_verify()?

password_hash() sert à créer un hachage sécurisé à partir d’un mot de passe avant de l’enregistrer dans la base de données. password_verify() sert à vérifier si un mot de passe saisi correspond au hachage enregistré.

## 8. Pourquoi régénérer l’identifiant de session après connexion?

Il faut régénérer l’identifiant de session après la connexion pour éviter les attaques par fixation de session. Cela remplace l’ancien identifiant par un nouvel identifiant connu uniquement par le serveur et le navigateur de l’utilisateur.

## 9. Pourquoi un utilisateur ne doit-il pas pouvoir modifier librement le ticket d’un autre utilisateur?

Un utilisateur ne doit pas pouvoir modifier le ticket d’un autre utilisateur pour empêcher les accès non autorisés et la modification de données qui ne lui appartiennent pas. Le serveur doit vérifier que le ticket existe, que l’utilisateur est connecté et qu’il possède les droits nécessaires.

## 10. À quoi sert un jeton CSRF?

Un jeton CSRF sert à vérifier qu’une requête envoyée par un formulaire provient bien de l’application et de l’utilisateur attendu. Il empêche un site malveillant de faire exécuter une action à l’insu de l’utilisateur connecté

## 11. Quelle différence existe entre validation métier et validation des données reçues du navigateur?

La validation des données reçues vérifie que les informations envoyées ont un format correct, par exemple un titre non vide ou un identifiant numérique. La validation métier vérifie que l’action respecte les règles de l’application, par exemple le droit d’un utilisateur à modifier un ticket.

## 12. Quel est l’intérêt d’une transaction SQL?

Une transaction SQL permet de regrouper plusieurs opérations en une seule unité. Si toutes les opérations réussissent, elles sont validées. Si une opération échoue, les modifications peuvent être annulées afin de préserver la cohérence de la base de données.