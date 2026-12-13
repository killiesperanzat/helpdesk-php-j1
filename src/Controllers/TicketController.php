<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Entite\Ticket;
use App\Services\TicketService;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): ?Ticket
    {
        return $this->ticketService->getTicket($id);
    }

    public function create(Ticket $ticket): Ticket
    {
        return $this->ticketService->createTicket($ticket);
    }

    public function close(int $id): bool
    {
        $ticket = $this->ticketService->getTicket($id);

        if ($ticket === null) {
            return false;
        }

        return $this->ticketService->closeTicket($ticket);
    }
}