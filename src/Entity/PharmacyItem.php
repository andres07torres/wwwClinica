<?php

namespace App\Entity;

use App\Repository\PharmacyItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PharmacyItemRepository::class)]
#[ORM\Table(name: 'pharmacy_item')]
class PharmacyItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    #[Assert\NotBlank(message: 'Ingrese el código del medicamento o insumo.')]
    private ?string $code = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el nombre genérico o comercial.')]
    private ?string $name = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Seleccione la categoría.')]
    private string $category = 'Medicamento';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese la presentación o unidad.')]
    private ?string $presentation = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El precio debe ser mayor o igual a 0.')]
    private float $unitPrice = 0.0;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El stock mínimo debe ser mayor o igual a 0.')]
    private int $minStock = 10;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El stock actual debe ser mayor o igual a 0.')]
    private int $currentStock = 0;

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

    public function getPresentation(): ?string
    {
        return $this->presentation;
    }

    public function setPresentation(?string $presentation): static
    {
        $this->presentation = $presentation;

        return $this;
    }

    public function getUnitPrice(): float
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(float $unitPrice): static
    {
        $this->unitPrice = $unitPrice;

        return $this;
    }

    public function getMinStock(): int
    {
        return $this->minStock;
    }

    public function setMinStock(int $minStock): static
    {
        $this->minStock = $minStock;

        return $this;
    }

    public function getCurrentStock(): int
    {
        return $this->currentStock;
    }

    public function setCurrentStock(int $currentStock): static
    {
        $this->currentStock = $currentStock;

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
