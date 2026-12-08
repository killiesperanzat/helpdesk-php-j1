<?php

require_once __DIR__ . '/../src/HelpdeskConfig.php';

echo "Nom de l'application : "
    . HelpdeskConfig::APPLICATION_NAME . "\n";

echo "Nombre maximal de tickets : "
    . HelpdeskConfig::MAX_TICKETS . "\n";

echo "Priorité par défaut : "
    . HelpdeskConfig::DEFAULT_PRIORITY . "\n\n";

echo "--- Création d'un ticket ---\n";

$priority = HelpdeskConfig::DEFAULT_PRIORITY;

echo "Priorité utilisée : " . $priority . "\n";