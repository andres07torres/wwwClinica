<?php

namespace App\Entity;

use App\Repository\InsuranceGlosaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InsuranceGlosaRepository::class)]
#[ORM\Table(name: 'insurance_glosa')]
class InsuranceGlosa
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $glosaCode = null;

    #[ORM\ManyToOne(targetEntity: InsuranceSettlement::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione la liquidación asociada.')]
    private ?InsuranceSettlement $settlement = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Ingrese el motivo de la glosa u objeción.')]
    private ?string $reason = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el monto objetado.')]
    #[Assert\Positive(message: 'El monto objetado debe ser mayor a 0.')]
    private ?float $objectedAmount = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El monto aceptado debe ser mayor o igual a 0.')]
    private float $acceptedAmount = 0.0;

    #[ORM\Column(length: 30)]
    private string $status = 'Pendiente';

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dueDate = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el responsable.')]
    private ?string $createdBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGlosaCode(): ?string
    {
        return $this->glosaCode;
    }

    public function setGlosaCode(string $glosaCode): static
    {
        $this->glosaCode = $glosaCode;

        return $this;
    }

    public function getSettlement(): ?InsuranceSettlement
    {
        return $this->settlement;
    }

    public function setSettlement(?InsuranceSettlement $settlement): static
    {
        $this->settlement = $settlement;

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason;

        return $this;
    }

    public function getObjectedAmount(): ?float
    {
        return $this->objectedAmount;
    }

    public function setObjectedAmount(?float $objectedAmount): static
    {
        $this->objectedAmount = $objectedAmount;

        return $this;
    }

    public function getAcceptedAmount(): float
    {
        return $this->acceptedAmount;
    }

    public function setAcceptedAmount(float $acceptedAmount): static
    {
        $this->acceptedAmount = $acceptedAmount;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getDueDate(): ?\DateTimeImmutable
    {
        return $this->dueDate;
    }

    public function setDueDate(?\DateTimeImmutable $dueDate): static
    {
        $this->dueDate = $dueDate;

        return $this;
    }

    public function getCreatedBy(): ?string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?string $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
