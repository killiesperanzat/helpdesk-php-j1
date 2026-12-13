<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$users = new UserRepository();

$user = $users->findByEmail(
    'hailey@email.fr'
);

var_dump($user);

echo "\n\nTEST PASSWORD VERIFY\n";

var_dump(
    password_verify(
        '2y$12$JbzctbgP8UWvk5Qnj0vQ9O/ZV4CFas1t2Rb9yNHQWIg.sYTTYpTiy',
        $user['password']
    )
);