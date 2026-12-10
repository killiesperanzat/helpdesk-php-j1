# Bilan Jour 2

## 1. Pourquoi un ticket ne doit-il pas hériter de User ?
Parce qu'un ticket n'est pas un utilisateur. Un ticket est créé ou géré par un utilisateur, mais il ne possède pas les mêmes caractéristiques.

## 2. Quel est l’intérêt de rendre User abstraite ?
Cela empêche la création directe d'un utilisateur générique et oblige à utiliser des classes spécialisées comme Client ou Technician.

## 3. Quelle différence existe-t-il entre une classe abstraite et une interface ?
Une classe abstraite peut contenir des attributs et du code déjà implémenté, alors qu'une interface définit uniquement un contrat à respecter.

## 4. Pourquoi utiliser une interface pour les notifications ?
Parce qu'elle permet d'utiliser plusieurs systèmes de notification différents tout en gardant le même fonctionnement.

## 5. Quel est l’intérêt du polymorphisme dans une application qui doit évoluer ?
Il permet d'ajouter de nouveaux comportements sans modifier le code existant, ce qui facilite l'évolution de l'application.

## 6. Pourquoi est-il préférable qu’un service dépende d’une interface plutôt que d’une classe concrète ?
Cela rend le code plus souple et permet de remplacer facilement une implémentation par une autre.

## 7. Dans quel cas une relation entre objets est-elle préférable à l’héritage ?
Lorsqu'un objet utilise ou possède un autre objet sans être une spécialisation de celui-ci.