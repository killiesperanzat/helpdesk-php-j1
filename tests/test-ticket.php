<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'L\'ordinateur reste bloqué sur un écran noir',
    new Priority('haute'),
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    'Impossible d\'accéder à la messagerie',
    'Erreur de connexion à Outlook',
    new Priority('normale'),
    'en_cours'
);

echo $ticket1->getTitle() . "\n";
echo $ticket2->getTitle() . "\n\n";

$ticket1->changePriority(
    new Priority('critique')
);

echo $ticket1->getPriority()->getValue();

$ticket3 = new Ticket(
    3,
    'Problème imprimante',
    'L\'imprimante ne répond plus',
    new Priority('normale'),
    'ouvert'
);

echo "\n\n--- AVANT ---\n";
$ticket3->display();

$ticket3->changeTitle('Imprimante hors service');
$ticket3->changePriority(
    new Priority('haute')
);
$ticket3->close();

echo "\n--- APRES ---\n";
$ticket3->display();

echo "\n--- TEST titre valide ---\n";
$ticket3->changeTitle("Nouvelle imprimante");
echo $ticket3->getTitle() . "\n";

echo "\n--- TEST titre vide ---\n";

try {
    $ticket3->changeTitle("");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

echo "\n--- TEST priorité invalide ---\n";

try {
    $ticket3->changePriority(
        new Priority('urgente++')
    );
}
catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
