<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;

$repository = new TicketRepository();
$service = new TicketService($repository);

$client = new Client(
    1,
    'Alice',
    'alice@test.fr'
);

echo "=== TITRE VALIDE ===\n";

try {

    $ticket = new Ticket(
        1,
        'Mon ticket',
        'Description suffisamment longue',
        new Priority('high'),
        'open',
        $client
    );

    $id = $service->createTicket($ticket);

    echo "Ticket créé : " . $id . "\n";

} catch (Exception $e) {

    echo $e->getMessage() . "\n";
}

echo "\n=== TITRE VIDE ===\n";

try {

    $ticket = new Ticket(
        2,
        '',
        'Description suffisamment longue',
        new Priority('high'),
        'open',
        $client
    );

    $service->createTicket($ticket);

} catch (Exception $e) {

    echo $e->getMessage() . "\n";
}

echo "\n=== DESCRIPTION TROP COURTE ===\n";

try {

    $ticket = new Ticket(
        3,
        'Ticket',
        'court',
        new Priority('high'),
        'open',
        $client
    );

    $service->createTicket($ticket);

} catch (Exception $e) {

    echo $e->getMessage() . "\n";
}

echo "\n=== PRIORITE INVALIDE ===\n";

try {

    $priority = new Priority('abc');

} catch (Exception $e) {

    echo $e->getMessage() . "\n";
}