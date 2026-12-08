<?php

require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Technician.php';
require_once __DIR__ . '/../src/Entite/Comment.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';
require_once __DIR__ . '/../src/Priority.php';

$user = new User('Alice');

$technician = new Technician('Bob');

$ticket = new Ticket(
    1,
    'Ordinateur en panne',
    'Ecran noir au démarrage',
    new Priority('haute'),
    'ouvert',
    $user
);

$ticket->assignTo($technician);

$comment1 = new Comment(
    'Je regarde le problème.'
);

$comment2 = new Comment(
    'Le problème est résolu.'
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "=== TICKET ===\n";

echo "Titre : "
    . $ticket->getTitle()
    . "\n";

echo "Créateur : "
    . $ticket->getCreator()->getName()
    . "\n";

echo "Technicien : "
    . $ticket->getAssignedTechnician()->getName()
    . "\n";

echo "\nCommentaires :\n";

foreach ($ticket->getComments() as $comment) {
    echo "- "
        . $comment->getMessage()
        . "\n";
}