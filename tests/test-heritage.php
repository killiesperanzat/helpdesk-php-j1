<?php

require_once __DIR__ . '/../src/Entite/User.php';
require_once __DIR__ . '/../src/Entite/Client.php';
require_once __DIR__ . '/../src/Entite/Technician.php';

$client = new Client(
    1,
    'Marinette Avinion',
    'marinette@gmail.com'
);

$technician = new Technician(
    2,
    'Maria Dubois',
    'maria@gmail.com',
    'Réseau'
);

echo "Client :\n";
echo $client->getId() . "\n";
echo $client->getName() . "\n";
echo $client->getEmail() . "\n";
echo $client->getDisplayName() . "\n";
echo $client->getRole() . "\n\n";

echo "Technicien :\n";
echo $technician->getId() . "\n";
echo $technician->getName() . "\n";
echo $technician->getEmail() . "\n";
echo $technician->getDisplayName() . "\n";
echo $technician->getRole() . " " . $technician->getSpeciality();