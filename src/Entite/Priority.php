<?php

namespace App\Entite;

use InvalidArgumentException;

class Priority
{
    private string $value;

    public function __construct(string $value)
    {
        $allowedPriorities = [
            'low',
            'normal',
            'high',
            'urgent'
        ];

        if (!in_array($value, $allowedPriorities, true)) {
            throw new InvalidArgumentException(
                'Priorité invalide.'
            );
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(Priority $priority): bool
    {
        return $this->value === $priority->getValue();
    }
}