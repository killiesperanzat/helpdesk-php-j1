<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=helpdesk;charset=utf8mb4',
    'root',
    ''
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$email = 'test@example.com';
$password = 'Test1234!';

$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = '
    INSERT INTO users (email, password)
    VALUES (:email, :password)
';

$statement = $pdo->prepare($sql);

$statement->execute([
    'email' => $email,
    'password' => $hash
]);

echo 'Utilisateur créé avec succès.';