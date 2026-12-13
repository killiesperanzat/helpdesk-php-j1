<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$users = new UserRepository();

$auth = new AuthService($users);

$user = $auth->login(
    'hailey@email.fr',
    'password_hash()'
);

var_dump($user);