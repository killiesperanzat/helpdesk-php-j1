<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;
use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

echo "--- CREATION DES TICKETS ---\n\n";

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'L ordinateur reste bloqué sur un écran noir',
    new Priority('haute'),
    'ouvert',
    $client
);

$ticket2 = new Ticket(
    2,
    'Problème de connexion Wi-Fi',
    'La connexion est instable',
    new Priority('normale'),
    'ouvert',
    $client
);

$ticket3 = new Ticket(
    3,
    'Accès à la messagerie impossible',
    'Impossible de se connecter à Outlook',
    new Priority('critique'),
    'ouvert',
    $client
);

$controller->create($ticket1);
$controller->create($ticket2);
$controller->create($ticket3);

echo "\n--- TEST priorité valide ---\n";

echo "\n--- LISTE DES TICKETS ---\n";

foreach ($controller->index() as $ticket) {
    echo $ticket->getId() . ' - ' . $ticket->getTitle() . "\n";
}

$ticket3->changePriority(
    new Priority('critique')
);
echo $ticket3->getPriority()->getValue() . "\n";

echo "\n--- ETAT INITIAL ---\n\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();
echo "\n";

echo "\n--- MODIFICATIONS ---\n";

$ticket2->changePriority(
    new Priority('haute')
);
$ticket3->changeTitle('Messagerie Outlook inaccessible');

$controller->close($ticket1->getId());

echo "\n--- TEST DEUXIEME FERMETURE ---\n";

var_dump(
    $controller->close($ticket1->getId())
);

echo "\n--- ETAT FINAL ---\n\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();
echo "\n";