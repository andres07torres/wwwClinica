<?php

namespace App\Entity;

use App\Repository\InsuranceSettlementRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InsuranceSettlementRepository::class)]
#[ORM\Table(name: 'insurance_settlement')]
class InsuranceSettlement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $settlementCode = null;

    #[ORM\ManyToOne(targetEntity: InsurancePlan::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione la aseguradora o plan.')]
    private ?InsurancePlan $plan = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Ingrese el periodo de liquidación.')]
    private ?string $periodLabel = null;

    #[ORM\Column]
    #[Assert\Positive(message: 'La cantidad de atenciones debe ser mayor a 0.')]
    private int $claimCount = 1;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el monto facturado.')]
    #[Assert\Positive(message: 'El monto facturado debe ser mayor a 0.')]
    private ?float $billedAmount = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El monto aprobado debe ser mayor o igual a 0.')]
    private float $approvedAmount = 0.0;

    #[ORM\Column(length: 30)]
    private string $status = 'Enviada';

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

    public function getSettlementCode(): ?string
    {
        return $this->settlementCode;
    }

    public function setSettlementCode(string $settlementCode): static
    {
        $this->settlementCode = $settlementCode;

        return $this;
    }

    public function getPlan(): ?InsurancePlan
    {
        return $this->plan;
    }

    public function setPlan(?InsurancePlan $plan): static
    {
        $this->plan = $plan;

        return $this;
    }

    public function getPeriodLabel(): ?string
    {
        return $this->periodLabel;
    }

    public function setPeriodLabel(?string $periodLabel): static
    {
        $this->periodLabel = $periodLabel;

        return $this;
    }

    public function getClaimCount(): int
    {
        return $this->claimCount;
    }

    public function setClaimCount(int $claimCount): static
    {
        $this->claimCount = $claimCount;

        return $this;
    }

    public function getBilledAmount(): ?float
    {
        return $this->billedAmount;
    }

    public function setBilledAmount(?float $billedAmount): static
    {
        $this->billedAmount = $billedAmount;

        return $this;
    }

    public function getApprovedAmount(): float
    {
        return $this->approvedAmount;
    }

    public function setApprovedAmount(float $approvedAmount): static
    {
        $this->approvedAmount = $approvedAmount;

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
