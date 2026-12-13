<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;

$repository = new UserRepository();

var_dump(
    $repository->findByEmail(
        'hailey@email.fr'
    )
);