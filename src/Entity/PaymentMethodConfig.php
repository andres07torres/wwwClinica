<?php

namespace App\Entity;

use App\Repository\PaymentMethodConfigRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PaymentMethodConfigRepository::class)]
#[ORM\Table(name: 'billing_payment_method')]
class PaymentMethodConfig
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Ingrese el nombre del medio de pago.')]
    private ?string $name = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Seleccione el tipo de medio de pago.')]
    private string $methodType = 'Efectivo';

    #[ORM\Column(type: 'float')]
    #[Assert\Range(min: 0, max: 50, notInRangeMessage: 'La comisión debe estar entre 0% y 50%.')]
    private float $commissionPercent = 0.0;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $accountReference = null;

    #[ORM\Column]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getMethodType(): string
    {
        return $this->methodType;
    }

    public function setMethodType(string $methodType): static
    {
        $this->methodType = $methodType;

        return $this;
    }

    public function getCommissionPercent(): float
    {
        return $this->commissionPercent;
    }

    public function setCommissionPercent(float $commissionPercent): static
    {
        $this->commissionPercent = $commissionPercent;

        return $this;
    }

    public function getAccountReference(): ?string
    {
        return $this->accountReference;
    }

    public function setAccountReference(?string $accountReference): static
    {
        $this->accountReference = $accountReference;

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
