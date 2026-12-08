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
    'Ecran noir',
    new Priority('haute'),
    'ouvert',
    $user
);

// Test 1
assert($ticket->getCreator() === $user);

// Test 2
$ticket->assignTo($technician);

assert($ticket->getAssignedTechnician() === $technician);

// Test 3
$ticket->unassign();

assert($ticket->getAssignedTechnician() === null);

// Test 4
$comment1 = new Comment('Premier commentaire');
$comment2 = new Comment('Second commentaire');

$ticket->addComment($comment1);
$ticket->addComment($comment2);

// Test 5
assert(count($ticket->getComments()) === 2);

// Test 6
assert($ticket->getComments()[0] === $comment1);

assert($ticket->getComments()[1] === $comment2);

echo "Tous les tests sont validés.\n";