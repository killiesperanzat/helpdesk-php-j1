<?php

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(
        random_bytes(32)
    );
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un ticket</title>
</head>
<body>

    <h1>Créer un ticket</h1>

    <form method="POST" action="create-ticket.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['csrf_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <label for="title">Titre :</label>
        <input
            type="text"
            id="title"
            name="title"
        >

        <br><br>

        <label for="description">Description :</label>
        <textarea
            id="description"
            name="description"
        ></textarea>

        <br><br>

        <label for="priority">Priorité :</label>
        <select
            id="priority"
            name="priority"
        >
            <option value="low">Basse</option>
            <option value="normal">Normale</option>
            <option value="high">Haute</option>
        </select>

        <br><br>

        <button type="submit">
            Créer le ticket
        </button>

    </form>

</body>
</html>