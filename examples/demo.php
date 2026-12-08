<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Priority.php';

use App\Entity\User;
use App\Entity\Technician;
use App\Entity\Comment;
use App\Entity\Ticket;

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