<?php

namespace App\Repositories;

use App\Entite\Ticket;

interface TicketRepositoryInterface
{
    public function create(Ticket $ticket): Ticket;

    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    /**
     * @return Ticket[]
     */
    public function findAll(): array;

    /**
     * @return Ticket[]
     */
    public function findByUserId(int $userId): array;

    public function update(Ticket $ticket): bool;

    public function delete(int $id): bool;
}