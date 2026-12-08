<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entite/Comment.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';
require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Priority.php';

function displayNotification(
    NotifiableInterface $item
): void {
    echo $item->getNotificationMessage() . "\n";
}

$client = new Client(
    1,
    'Alice Martin',
    'alice@example.com'
);

$ticket = new Ticket(
    12,
    'Connexion impossible',
    'Erreur de connexion',
    new Priority('haute'),
    'ouvert',
    $client
);

$comment = new Comment(
    'Le problème est résolu.'
);

$items = [
    $ticket,
    $comment
];

foreach ($items as $item) {
    displayNotification($item);
}