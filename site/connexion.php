<?php

session_start();

$pdo = new PDO(
    'mysql:host=localhost;dbname=helpdesk;charset=utf8mb4',
    'root',
    ''
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = '
    SELECT id, email, password
    FROM users
    WHERE email = :email
    LIMIT 1
';

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'email' => $email
    ]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (
        $user
        && password_verify($password, $user['password'])
    ) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];

        header('Location: formulaire-ticket.php');
        exit;
    }

    $message = 'Email ou mot de passe incorrect.';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        ) ?></p>
    <?php endif; ?>

    <form method="POST" action="connexion.php">

        <label for="email">Adresse e-mail :</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >

        <br><br>

        <label for="password">Mot de passe :</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <br><br>

        <button type="submit">
            Se connecter
        </button>

    </form>

</body>
</html>