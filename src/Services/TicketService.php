<?php

declare(strict_types=1);

namespace App\Services;

use App\Entite\Ticket;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(Ticket $ticket): Ticket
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
            'urgent',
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

    public function getTicket(int $id): ?Ticket
    {
        return $this->repository->findById($id);
    }

    /**
     * @return Ticket[]
     */
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    /**
     * @return Ticket[]
     */
    public function getTicketsByUser(int $userId): array
    {
        return $this->repository->findByUserId($userId);
    }

    public function closeTicket(Ticket $ticket): bool
    {
        $ticket->close();

        return $this->repository->update($ticket);
    }

    public function updateTicket(Ticket $ticket): bool
    {
        return $this->repository->update($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        return $this->repository->delete($id);
    }
}