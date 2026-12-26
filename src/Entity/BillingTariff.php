<?php

namespace App\Entity;

use App\Repository\BillingTariffRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BillingTariffRepository::class)]
#[ORM\Table(name: 'billing_tariff')]
class BillingTariff
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    #[Assert\NotBlank(message: 'Ingrese el código del tarifario.')]
    private ?string $code = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el nombre del servicio o arancel.')]
    private ?string $name = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Seleccione la categoría.')]
    private string $category = 'Consulta';

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el precio base.')]
    #[Assert\PositiveOrZero(message: 'El precio debe ser mayor o igual a 0.')]
    private ?float $basePrice = null;

    #[ORM\Column(type: 'float')]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'El impuesto debe estar entre 0% y 100%.')]
    private float $taxRate = 0.0;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getBasePrice(): ?float
    {
        return $this->basePrice;
    }

    public function setBasePrice(?float $basePrice): static
    {
        $this->basePrice = $basePrice;

        return $this;
    }

    public function getTaxRate(): float
    {
        return $this->taxRate;
    }

    public function setTaxRate(float $taxRate): static
    {
        $this->taxRate = $taxRate;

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
