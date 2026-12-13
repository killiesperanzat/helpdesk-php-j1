<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Vous devez être connecté.');
}

$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token)
    || !hash_equals(
        $_SESSION['csrf_token'] ?? '',
        $token
    )
) {
    http_response_code(403);
    exit('Requête non autorisée.');
}

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$priority = $_POST['priority'] ?? '';

if (
    !is_string($title)
    || !is_string($description)
    || !is_string($priority)
) {
    http_response_code(400);
    exit('Données invalides.');
}

$title = trim($title);
$description = trim($description);
$priority = trim($priority);

if ($title === '') {
    exit('Le titre est obligatoire.');
}

if ($description === '') {
    exit('La description est obligatoire.');
}

$priorities = ['low', 'normal', 'high'];

if (!in_array($priority, $priorities, true)) {
    exit('Priorité invalide.');
}

$pdo = new PDO(
    'mysql:host=localhost;dbname=helpdesk;charset=utf8mb4',
    'root',
    ''
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$sql = '
    INSERT INTO tickets
        (user_id, title, description, priority)
    VALUES
        (:user_id, :title, :description, :priority)
';

$statement = $pdo->prepare($sql);

$statement->execute([
    'user_id' => $_SESSION['user_id'],
    'title' => $title,
    'description' => $description,
    'priority' => $priority
]);

echo 'Ticket créé avec succès.';