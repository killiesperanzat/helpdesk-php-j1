<?php

require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';
require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';
require_once __DIR__ . '/../src/Entite/Priority.php';

use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;
use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

$ticket = new Ticket(
    1,
    'Ordinateur en panne',
    'Le poste ne démarre plus',
    new Priority('haute'),
    'ouvert',
    $client
);

$controller->create($ticket);

echo "--- LISTE DES TICKETS ---\n";

$tickets = $controller->index();

echo count($tickets) . "\n";

echo "\n--- DETAIL DU TICKET ---\n";

$ticketFound = $controller->show(1);

echo $ticketFound->getTitle() . "\n";

echo "\n--- TICKET INEXISTANT ---\n";

var_dump(
    $controller->show(99)
);

echo "\n--- FERMETURE ---\n";

var_dump(
    $controller->close(1)
);

echo $ticket->getStatus() . "\n";

echo "\n--- DEUXIEME FERMETURE ---\n";

var_dump(
    $controller->close(1)
);