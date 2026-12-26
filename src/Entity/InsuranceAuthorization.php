<?php

namespace App\Entity;

use App\Repository\InsuranceAuthorizationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InsuranceAuthorizationRepository::class)]
#[ORM\Table(name: 'insurance_authorization')]
class InsuranceAuthorization
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $authCode = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(targetEntity: InsurancePlan::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione el plan o aseguradora.')]
    private ?InsurancePlan $plan = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el procedimiento o estudio a autorizar.')]
    private ?string $procedureName = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el monto solicitado.')]
    #[Assert\Positive(message: 'El monto debe ser mayor a 0.')]
    private ?float $requestedAmount = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El monto aprobado debe ser mayor o igual a 0.')]
    private float $approvedAmount = 0.0;

    #[ORM\Column(length: 30)]
    private string $status = 'Solicitada';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el solicitante.')]
    private ?string $requestedBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $requestedAt;

    public function __construct()
    {
        $this->requestedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAuthCode(): ?string
    {
        return $this->authCode;
    }

    public function setAuthCode(string $authCode): static
    {
        $this->authCode = $authCode;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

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

    public function getProcedureName(): ?string
    {
        return $this->procedureName;
    }

    public function setProcedureName(?string $procedureName): static
    {
        $this->procedureName = $procedureName;

        return $this;
    }

    public function getRequestedAmount(): ?float
    {
        return $this->requestedAmount;
    }

    public function setRequestedAmount(?float $requestedAmount): static
    {
        $this->requestedAmount = $requestedAmount;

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

    public function getRequestedBy(): ?string
    {
        return $this->requestedBy;
    }

    public function setRequestedBy(?string $requestedBy): static
    {
        $this->requestedBy = $requestedBy;

        return $this;
    }

    public function getRequestedAt(): \DateTimeImmutable
    {
        return $this->requestedAt;
    }

    public function setRequestedAt(\DateTimeImmutable $requestedAt): static
    {
        $this->requestedAt = $requestedAt;

        return $this;
    }
}
