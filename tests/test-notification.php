<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Priority.php';
require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

$ticket = new Ticket(
    25,
    'Connexion impossible',
    'Erreur de connexion',
    new Priority('haute'),
    'ouvert',
    $client
);


$comment = new Comment(
    'Le problème est résolu.'
    );
    
echo $ticket->getNotificationMessage() . "\n";
echo $comment->getNotificationMessage();