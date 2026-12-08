<?php

require_once __DIR__ . '/../src/Priority.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

use App\Entity\Ticket;

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Écran noir au démarrage',
    new Priority('haute'),
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    'Connexion Wi-Fi impossible',
    'Aucun réseau détecté',
    new Priority('normale'),
    'ouvert'
);

$ticket3 = new Ticket(
    3,
    'Messagerie inaccessible',
    'Impossible de se connecter',
    new Priority('critique'),
    'ouvert'
);

$ticket4 = new Ticket(
    4,
    'Imprimante bloquée',
    'Erreur lors de l\'impression',
    new Priority('critique'),
    'ouvert'
);

$tickets = [
    $ticket1,
    $ticket2,
    $ticket3,
    $ticket4
];

echo "--- LISTE DES TICKETS ---\n";

foreach ($tickets as $ticket) {
    echo "- " . $ticket->getTitle() . "\n";
}

echo "\nNombre total de tickets : " . count($tickets) . "\n";

echo "\n--- TICKETS CRITIQUES ---\n";

foreach ($tickets as $ticket) {
    if (
        $ticket->getPriority()->equals(
            new Priority('critique')
    )
    ) {
        echo "- " . $ticket->getTitle() . "\n";
    }
}
