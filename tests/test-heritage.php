<?php

require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Technician.php';

$client = new Client(
    1,
    'Alice Martin',
    'alice@example.com'
);

$technician = new Technician(
    2,
    'Karim Dupont',
    'karim@example.com',
    'Réseau'
);

assert($client instanceof User);
assert($technician instanceof User);

echo $client->getRole() . "\n";
echo $technician->getRole() . "\n";

echo $technician->getSpeciality() . "\n";