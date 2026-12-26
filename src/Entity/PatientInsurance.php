<?php

namespace App\Entity;

use App\Repository\PatientInsuranceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PatientInsuranceRepository::class)]
class PatientInsurance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class, inversedBy: 'insurances')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el nombre de la aseguradora o convenio.')]
    private ?string $insurerName = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el plan o cobertura.')]
    private ?string $planName = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Ingrese el número de póliza o afiliación.')]
    private ?string $policyNumber = null;

    #[ORM\Column]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'La cobertura debe estar entre {{ min }}% y {{ max }}%.')]
    private int $coveragePercent = 80;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $validUntil = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $isPrimary = true;

    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;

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

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    public function getInsurerName(): ?string
    {
        return $this->insurerName;
    }

    public function setInsurerName(string $insurerName): static
    {
        $this->insurerName = trim($insurerName);

        return $this;
    }

    public function getPlanName(): ?string
    {
        return $this->planName;
    }

    public function setPlanName(string $planName): static
    {
        $this->planName = trim($planName);

        return $this;
    }

    public function getPolicyNumber(): ?string
    {
        return $this->policyNumber;
    }

    public function setPolicyNumber(string $policyNumber): static
    {
        $this->policyNumber = trim($policyNumber);

        return $this;
    }

    public function getCoveragePercent(): int
    {
        return $this->coveragePercent;
    }

    public function setCoveragePercent(int $coveragePercent): static
    {
        $this->coveragePercent = $coveragePercent;

        return $this;
    }

    public function getValidUntil(): ?\DateTimeImmutable
    {
        return $this->validUntil;
    }

    public function setValidUntil(?\DateTimeImmutable $validUntil): static
    {
        $this->validUntil = $validUntil;

        return $this;
    }

    public function isPrimary(): bool
    {
        return $this->isPrimary;
    }

    public function setIsPrimary(bool $isPrimary): static
    {
        $this->isPrimary = $isPrimary;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
