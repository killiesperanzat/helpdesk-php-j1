<?php

require_once __DIR__ . '/../src/Priority.php';

echo "--- PRIORITE VALIDE ---\n";

$priority1 = new Priority('haute');

echo $priority1->getValue() . "\n";

echo "\n--- COMPARAISON ---\n";

$priority2 = new Priority('haute');
$priority3 = new Priority('basse');

var_dump($priority1->equals($priority2));
var_dump($priority1->equals($priority3));

echo "\n--- PRIORITE INVALIDE ---\n";

try {
    $priority4 = new Priority('urgentissime');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}