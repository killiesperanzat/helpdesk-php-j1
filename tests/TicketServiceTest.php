<?php

require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Ticket.php';
require_once __DIR__ . '/../src/Entite/Priority.php';

use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;

$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

echo "--- CREATION D'UN TICKET ---\n";

$ticket = new Ticket(
    1,
    'Ordinateur en panne',
    'Le poste ne démarre plus',
    new Priority('haute'),
    'ouvert',
    $client
);

$ticketService->createTicket($ticket);

echo "Nombre de tickets : " . count($ticketService->getAllTickets()) . "\n\n";

echo "--- FERMETURE DU TICKET ---\n";

$ticketService->closeTicket($ticket->getId());

echo "Statut : " . $ticket->getStatus() . "\n\n";

echo "--- TENTATIVE DE FERMETURE UNE DEUXIEME FOIS ---\n";

var_dump(
    $ticketService->closeTicket($ticket->getId())
);

echo "\n";

echo "--- RECHERCHE D'UN TICKET INEXISTANT ---\n";

var_dump(
    $ticketService->getTicket(99)
);