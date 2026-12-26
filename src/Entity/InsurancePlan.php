<?php

namespace App\Entity;

use App\Repository\InsurancePlanRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InsurancePlanRepository::class)]
#[ORM\Table(name: 'insurance_plan')]
class InsurancePlan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    #[Assert\NotBlank(message: 'Ingrese el código del plan.')]
    private ?string $code = null;

    #[ORM\Column(length: 140)]
    #[Assert\NotBlank(message: 'Ingrese el nombre de la aseguradora o convenio.')]
    private ?string $insurerName = null;

    #[ORM\Column(length: 140)]
    #[Assert\NotBlank(message: 'Ingrese el nombre del plan.')]
    private ?string $planName = null;

    #[ORM\Column(type: 'float')]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'La cobertura debe estar entre 0% y 100%.')]
    private float $coveragePercent = 80.0;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El copago fijo debe ser mayor o igual a 0.')]
    private float $copayFixed = 0.0;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $contactPhone = null;

    #[ORM\Column]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getInsurerName(): ?string
    {
        return $this->insurerName;
    }

    public function setInsurerName(?string $insurerName): static
    {
        $this->insurerName = $insurerName;

        return $this;
    }

    public function getPlanName(): ?string
    {
        return $this->planName;
    }

    public function setPlanName(?string $planName): static
    {
        $this->planName = $planName;

        return $this;
    }

    public function getCoveragePercent(): float
    {
        return $this->coveragePercent;
    }

    public function setCoveragePercent(float $coveragePercent): static
    {
        $this->coveragePercent = $coveragePercent;

        return $this;
    }

    public function getCopayFixed(): float
    {
        return $this->copayFixed;
    }

    public function setCopayFixed(float $copayFixed): static
    {
        $this->copayFixed = $copayFixed;

        return $this;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function setContactPhone(?string $contactPhone): static
    {
        $this->contactPhone = $contactPhone;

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
}
