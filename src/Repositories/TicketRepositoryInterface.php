<?php

namespace App\Repositories;

use App\Entite\Ticket;

interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    public function findAll(): array;

    public function delete(int $id): bool;
}