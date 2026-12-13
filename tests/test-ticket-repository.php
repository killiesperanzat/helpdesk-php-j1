<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\TicketRepository;
use App\Entite\Client;
use App\Entite\Ticket;
use App\Entite\Priority;

$repository = new TicketRepository();

echo "=== CREATION UTILISATEUR ===\n";

$client = new Client(
    1,
    'Alice',
    'alice@test.fr'
);

echo "=== CREATION TICKET ===\n";

$ticket = new Ticket(
    1,
    'Test Repository',
    'Description de test',
    new Priority('high'),
    'open',
    $client
);

$ticketId = $repository->create($ticket);

echo "ID créé : " . $ticketId . "\n";

echo "\n=== RECHERCHE PAR ID ===\n";

$result = $repository->findById($ticketId);

var_dump($result);

echo "\n=== MODIFICATION ===\n";

/*
 * On crée un nouvel objet Ticket
 * avec l'identifiant généré dans la base.
 */

$ticketUpdated = new Ticket(
    $ticketId,
    'Titre modifié',
    'Description de test',
    new Priority('urgent'),
    'open',
    $client
);

$repository->update($ticketUpdated);

$result = $repository->findById($ticketId);

var_dump($result);

echo "\n=== SUPPRESSION ===\n";

var_dump(
    $repository->delete($ticketId)
);

echo "\n=== RECHERCHE APRES SUPPRESSION ===\n";

var_dump(
    $repository->findById($ticketId)
);

echo "\n=== ID INEXISTANT ===\n";

var_dump(
    $repository->findById(999999)
);