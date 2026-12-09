<?php

namespace App\Entite;

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

use App\Contract\NotifiableInterface;

class Comment implements NotifiableInterface
{
    public function __construct(
        private string $message
    ) {
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a été ajouté au ticket #25.';
    }
}