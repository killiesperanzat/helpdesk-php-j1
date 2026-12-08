<?php

require_once __DIR__ . '/../src/Priority.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

use App\Entity\Ticket;

$ticket1 = new Ticket(
    1,
    'Premier ticket',
    'Description',
    new Priority('haute'),
    'ouvert'
);

sleep(1);

$ticket2 = new Ticket(
    2,
    'Second ticket',
    'Description',
    new Priority('normale'),
    'ouvert'
);

echo $ticket1->getFormattedCreationDate() . "\n";
echo $ticket2->getFormattedCreationDate() . "\n";