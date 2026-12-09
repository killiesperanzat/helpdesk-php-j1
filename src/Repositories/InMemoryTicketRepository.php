<?php

namespace App\Repositories;

use App\Entite\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        if (isset($this->tickets[$id])) {
            return $this->tickets[$id];
        }

        return null;
    }

    public function findAll(): array
    {
        return $this->tickets;
    }

    public function delete(int $id): bool
    {
        if (isset($this->tickets[$id])) {
            unset($this->tickets[$id]);
            return true;
        }

        return false;
    }
}