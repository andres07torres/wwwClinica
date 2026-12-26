<?php

namespace App\Entity;

use App\Repository\ClinicalCatalogItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClinicalCatalogItemRepository::class)]
#[ORM\Table(name: 'config_clinical_catalog')]
class ClinicalCatalogItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Seleccione el tipo de catálogo.')]
    private string $catalogType = 'CIE-10';

    #[ORM\Column(length: 40)]
    #[Assert\NotBlank(message: 'Ingrese el código del ítem.')]
    private ?string $code = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el nombre o descripción.')]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCatalogType(): string
    {
        return $this->catalogType;
    }

    public function setCatalogType(string $catalogType): static
    {
        $this->catalogType = $catalogType;

        return $this;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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
