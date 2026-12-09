<?php

namespace App\Entite;

require_once __DIR__ . '/Priority.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Technician.php';
require_once __DIR__ . '/Comment.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

use DateTimeImmutable;
use App\Contract\NotifiableInterface;

class Ticket implements NotifiableInterface
{
    private readonly int $id;
    private string $title;
    private string $description;
    private Priority $priority;
    private string $status;
    private DateTimeImmutable $createdAt;
    private User $creator;

    public function __construct(
        int $id,
        string $title,
        string $description,
        Priority $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->createdAt = new DateTimeImmutable();   
        $this->creator = $creator;    
    }

    public function display(): void
    {
        echo "ID : " . $this->id . "\n";
        echo "Titre : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité : " . $this->priority->getValue() . "\n";
        echo "Statut : " . $this->status . "\n";
        echo "Date : " . $this->getFormattedCreationDate() . "\n";
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Titre invalide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(Priority $newPriority): void
    {
        $this->priority = $newPriority;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): Priority
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format('d/m/Y H:i');
    }

    public function getCreator(): User 
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    } 

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement ' .
        $this->status . '.';
    }
}