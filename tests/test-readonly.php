<?php

require_once __DIR__ . '/../src/Priority.php';
require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Écran noir au démarrage',
    new Priority('haute'),
    'ouvert'
);

echo "ID du ticket : " . $ticket->getId() . "\n";

    try {
    $reflection = new ReflectionClass($ticket);

    $property = $reflection->getProperty('id');

    $property->setAccessible(true);

    $property->setValue($ticket, 99);
}
catch (Error $e) {
    echo $e->getMessage() . "\n";
}