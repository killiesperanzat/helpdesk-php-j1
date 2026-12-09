<?php

require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';
require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Priority.php';

use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;
use App\Repositories\InMemoryTicketRepository;
use App\Repositories\TicketRepositoryInterface;

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

$repository = new InMemoryTicketRepository();

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'Écran noir au démarrage',
    new Priority('haute'),
    'ouvert',
    $client
);

$repository->save($ticket1);
echo "Nombre de tickets : " . count($repository->findAll()) . "\n";

$ticket2 = new Ticket(
    2,
    'Problème de connexion réseau',
    'Connexion impossible',
    new Priority('normale'),
    'ouvert',
    $client
);

$ticket3 = new Ticket(
    3,
    'Installation d\'un logiciel',
    'Besoin d\'installation',
    new Priority('normale'),
    'en cours',
    $client
);

$repository->save($ticket2);
$repository->save($ticket3);

echo "Total : " . count($repository->findAll()) . "\n";

$ticket = $repository->findById(2);
echo $ticket->getTitle() . "\n";

var_dump(
    $repository->findById(99)
);

var_dump(
    $repository->delete(2)
);

echo count(
    $repository->findAll()
);

var_dump(
    $repository->delete(99)
);