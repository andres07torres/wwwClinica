<?php

namespace App\Entity;

use App\Repository\InsuranceEligibilityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InsuranceEligibilityRepository::class)]
#[ORM\Table(name: 'insurance_eligibility')]
class InsuranceEligibility
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(targetEntity: InsurancePlan::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione el plan o aseguradora.')]
    private ?InsurancePlan $plan = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Ingrese el número de póliza o afiliado.')]
    private ?string $policyNumber = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Seleccione el estado de vigencia.')]
    private string $status = 'Vigente';

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $validUntil = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese quien verificó la elegibilidad.')]
    private ?string $verifiedBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $verifiedAt;

    public function __construct()
    {
        $this->verifiedAt = new \DateTimeImmutable();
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

    public function getPlan(): ?InsurancePlan
    {
        return $this->plan;
    }

    public function setPlan(?InsurancePlan $plan): static
    {
        $this->plan = $plan;

        return $this;
    }

    public function getPolicyNumber(): ?string
    {
        return $this->policyNumber;
    }

    public function setPolicyNumber(?string $policyNumber): static
    {
        $this->policyNumber = $policyNumber;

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

    public function getValidUntil(): ?\DateTimeImmutable
    {
        return $this->validUntil;
    }

    public function setValidUntil(?\DateTimeImmutable $validUntil): static
    {
        $this->validUntil = $validUntil;

        return $this;
    }

    public function getVerifiedBy(): ?string
    {
        return $this->verifiedBy;
    }

    public function setVerifiedBy(?string $verifiedBy): static
    {
        $this->verifiedBy = $verifiedBy;

        return $this;
    }

    public function getVerifiedAt(): \DateTimeImmutable
    {
        return $this->verifiedAt;
    }

    public function setVerifiedAt(\DateTimeImmutable $verifiedAt): static
    {
        $this->verifiedAt = $verifiedAt;

        return $this;
    }
}
