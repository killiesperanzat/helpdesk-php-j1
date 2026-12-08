<?php

require_once __DIR__ . '/../src/EmailValidator.php';

echo "--- EMAIL VALIDE ---\n";

$email = 'contact@helpdesk.fr';

if (EmailValidator::isValid($email)) {
    echo $email . " est valide.\n";
} else {
    echo $email . " est invalide.\n";
}

echo "\n--- EMAIL INVALIDE ---\n";

$email = 'contact-helpdesk.fr';

if (EmailValidator::isValid($email)) {
    echo $email . " est valide.\n";
} else {
    echo $email . " est invalide.\n";
}

echo "\n--- CHAINE VIDE ---\n";

$email = '';

if (EmailValidator::isValid($email)) {
    echo "Adresse valide.\n";
} else {
    echo "Adresse invalide.\n";
}