<?php

require_once __DIR__ . '/src/Priority.php';
require_once __DIR__ . '/src/Entity/Ticket.php';

use App\Entity\Ticket;

echo "=== CREATION DES TICKETS ===\n\n";

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'L ordinateur reste bloqué sur un écran noir',
    new Priority('haute'),
    'ouvert',
    '07/12/2026'
);

$ticket2 = new Ticket(
    2,
    'Problème de connexion Wi-Fi',
    'La connexion est instable',
    new Priority('normale'),
    'ouvert',
    '07/12/2026'
);

$ticket3 = new Ticket(
    3,
    'Accès à la messagerie impossible',
    'Impossible de se connecter à Outlook',
    new Priority('critique'),
    'ouvert',
    '07/12/2026'
);

echo "\n--- TEST priorité valide ---\n";

$ticket3->changePriority(
    new Priority('critique')
);
echo $ticket3->getPriority()->getValue() . "\n";

echo "\n--- ETAT INITIAL ---\n\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();
echo "\n";

echo "\n--- MODIFICATIONS ---\n";

$ticket2->changePriority(
    new Priority('haute')
);
$ticket3->changeTitle('Messagerie Outlook inaccessible');

$ticket1->close();

echo "\n--- ETAT FINAL ---\n\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();
echo "\n";