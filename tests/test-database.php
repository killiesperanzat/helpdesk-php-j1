<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

try {

    Database::getConnection();

    echo "Connexion réussie";

} catch (RuntimeException $e) {

    echo $e->getMessage();
}