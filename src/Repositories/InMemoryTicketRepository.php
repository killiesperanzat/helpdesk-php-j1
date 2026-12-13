<?php

namespace App\Repositories;

use App\Entite\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    /**
     * @var array<int, Ticket>
     */
    private array $tickets = [];

    public function create(Ticket $ticket): Ticket
    {
        $id = $ticket->getId();

        if (isset($this->tickets[$id])) {
            throw new \RuntimeException(
                "Un ticket avec l'identifiant {$id} existe déjà."
            );
        }

        $this->tickets[$id] = $ticket;

        return $ticket;
    }

    /**
     * Alias conservé si votre application utilise déjà save().
     */
    public function save(Ticket $ticket): Ticket
    {
        return $this->create($ticket);
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    /**
     * @return Ticket[]
     */
    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    /**
     * @return Ticket[]
     */
    public function findByUserId(int $userId): array
    {
        $tickets = [];

        foreach ($this->tickets as $ticket) {
            if ($ticket->getUserId() === $userId) {
                $tickets[] = $ticket;
            }
        }

        return $tickets;
    }

    public function update(Ticket $ticket): bool
    {
        $id = $ticket->getId();

        if (!isset($this->tickets[$id])) {
            return false;
        }

        $this->tickets[$id] = $ticket;

        return true;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}