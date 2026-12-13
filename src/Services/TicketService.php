<?php

declare(strict_types=1);

namespace App\Services;

use App\Entite\Ticket;
use App\Repositories\TicketRepository;
use InvalidArgumentException;

class TicketService
{
    public function __construct(
        private TicketRepository $repository
    ) {
    }

    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException(
                'Le titre est obligatoire.'
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description est trop courte.'
            );
        }

        $priorities = [
            'low',
            'normal',
            'high',
            'urgent'
        ];

        if (
            !in_array(
                $ticket->getPriority()->getValue(),
                $priorities,
                true
            )
        ) {
            throw new InvalidArgumentException(
                'Priorité invalide.'
            );
        }

        return $this->repository->create($ticket);
    }

    public function getTicket(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(Ticket $ticket): bool
    {
        return $this->repository->update($ticket);
    }
}