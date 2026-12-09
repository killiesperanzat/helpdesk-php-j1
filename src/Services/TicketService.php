<?php

namespace App\Services;

use App\Repositories\TicketRepositoryInterface;
use App\Entite\Ticket;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(Ticket $ticket): Ticket
    {
        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): ?Ticket
    {
        return $this->repository->findById($id);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): bool
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            return false;
        }

        if ($ticket->getStatus() === 'ferme') {
            return false;
        }

        $ticket->close();

        return true;
    }

    public function deleteTicket(int $id): bool
    {
        return $this->repository->delete($id);
    }
}