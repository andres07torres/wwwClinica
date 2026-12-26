<?php

namespace App\Entity;

use App\Repository\NotificationReadRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationReadRepository::class)]
#[ORM\Table(name: 'notification_read')]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_NOTIF_KEY', fields: ['user', 'notifKey'])]
class NotificationRead
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(length: 80)]
    private string $notifKey;

    #[ORM\Column]
    private \DateTimeImmutable $readAt;

    public function __construct(User $user, string $notifKey)
    {
        $this->user = $user;
        $this->notifKey = $notifKey;
        $this->readAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getNotifKey(): string
    {
        return $this->notifKey;
    }

    public function getReadAt(): \DateTimeImmutable
    {
        return $this->readAt;
    }

    public function setReadAt(\DateTimeImmutable $readAt): static
    {
        $this->readAt = $readAt;

        return $this;
    }
}
