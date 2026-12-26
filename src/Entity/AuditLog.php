<?php

namespace App\Entity;

use App\Repository\AuditLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuditLogRepository::class)]
#[ORM\Table(name: 'audit_log')]
class AuditLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private string $actorEmail;

    #[ORM\Column(length: 120)]
    private string $actorName;

    #[ORM\Column(length: 40)]
    private string $action;

    #[ORM\Column(length: 60)]
    private string $module;

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $entityType = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $entityId = null;

    #[ORM\Column(type: Types::TEXT)]
    private string $description;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ipAddress = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        string $actorEmail,
        string $actorName,
        string $action,
        string $module,
        string $description,
        ?string $entityType = null,
        ?string $entityId = null,
        ?string $ipAddress = null,
    ) {
        $this->actorEmail = $actorEmail;
        $this->actorName = $actorName;
        $this->action = $action;
        $this->module = $module;
        $this->description = $description;
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->ipAddress = $ipAddress;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getActorEmail(): string
    {
        return $this->actorEmail;
    }

    public function getActorName(): string
    {
        return $this->actorName;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getModule(): string
    {
        return $this->module;
    }

    public function getEntityType(): ?string
    {
        return $this->entityType;
    }

    public function getEntityId(): ?string
    {
        return $this->entityId;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
