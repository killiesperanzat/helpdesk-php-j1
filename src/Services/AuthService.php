<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {
    }

    public function login(
        string $email,
        string $password
    ): ?array {

        $user = $this->users->findByEmail(
            $email
        );

        if ($user === null) {
            return null;
        }

        if (
            !password_verify(
                $password,
                $user['password']
            )
        ) {
            return null;
        }

        return $user;
    }

public function createSession(array $user): void
{
    session_start();

    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => $user['id'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
}

public function logout(): void
{
    session_start();

    $_SESSION = [];

    session_destroy();
}

}