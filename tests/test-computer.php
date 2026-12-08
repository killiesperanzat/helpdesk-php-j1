<?php

require_once __DIR__ . '/../src/Computer.php';

$computer1 = new Computer(
    1,
    'Dell',
    'Latitude 5520',
    true,
    new DateTimeImmutable('2024-03-15')
);

$computer2 = new Computer(
    2,
    'HP',
    'ProBook 450',
    false,
    new DateTimeImmutable('2023-09-10')
);

echo "---ORDINATEUR 1 ---\n";
echo $computer1->getDescription() . "\n";
echo "Date d'achat : " . $computer1->getPurchaseDate()->format('d/m/Y') . "\n";

echo "Opérationnel : ";
echo $computer1->isOperational() ? "Oui" : "Non";
echo "\n\n";

echo "--- ORDINATEUR 2 ---\n";
echo $computer2->getDescription() . "\n";
echo "Date d'achat : " . $computer2->getPurchaseDate()->format('d/m/Y') . "\n";

echo "Opérationnel : ";
echo $computer2->isOperational() ? "Oui" : "Non";
echo "\n\n";

echo "--- MISE HORS SERVICE DU PC 1 ---\n";

$computer1->markAsOutOfService();

echo "Opérationnel : ";
echo $computer1->isOperational() ? "Oui" : "Non";
echo "\n";