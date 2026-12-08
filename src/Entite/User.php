<?php

abstract class User
{
    public function __construct(
        protected int $id,
        protected string $name,
        protected string $email
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->email . ')';
    }

    abstract public function getRole(): string;
}