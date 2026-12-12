# Activité 3.1.4
3. Identifier les clés primaires.
    - pour la table users : id
    - pour la table

4. Identifier la clé étrangère entre tickets et users.
    - user_id

5. Expliquer pourquoi l’adresse e-mail doit être unique.
    - L'addres e-mail doit etre unique pour permettre d'identifier chaque utilisateur de manière unique, car deux utilisateurs ne peuvent avoir et/ou utiliser la même addresse e-mail.

6. Expliquer pourquoi un ticket ne peut pas être créé sans utilisateur associé
    - Un ticket ne peut pas être créé sans utilisateur associé car la colonne user_id de la table tickets est une clé étrangère qui référence la colonne id de la table users. Cette contrainte garantit que chaque ticket est lié à un utilisateur existant et empêche les incohérences dans la base de données.

Courte explication des relations et contraites 