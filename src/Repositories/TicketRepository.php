<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Database;
use App\Entite\Ticket;
use PDO;

class TicketRepository implements TicketRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
    {
        $sql = "
            SELECT *
            FROM tickets
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'user_id' => $userId
        ]);

        return $statement->fetchAll();
    }

    public function create(Ticket $ticket): int
    {
        $sql = "
            INSERT INTO tickets (
                title,
                description,
                priority,
                status,
                user_id
            )
            VALUES (
                :title,
                :description,
                :priority,
                :status,
                :user_id
            )
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority()->getValue(),
            'status' => $ticket->getStatus(),
            'user_id' => $ticket->getUserId()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Ticket $ticket): bool
    {
        $sql = "
            UPDATE tickets
            SET
                title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority()->getValue(),
            'status' => $ticket->getStatus(),
            'id' => $ticket->getId()
        ]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        return $statement->rowCount() > 0;
    }
}