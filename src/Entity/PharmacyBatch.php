<?php

namespace App\Entity;

use App\Repository\PharmacyBatchRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PharmacyBatchRepository::class)]
#[ORM\Table(name: 'pharmacy_batch')]
class PharmacyBatch
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: PharmacyItem::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione el medicamento o insumo.')]
    private ?PharmacyItem $item = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Ingrese el número de lote.')]
    private ?string $batchNumber = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'Ingrese la fecha de vencimiento.')]
    private ?\DateTimeImmutable $expiryDate = null;

    #[ORM\Column]
    #[Assert\Positive(message: 'La cantidad debe ser mayor a 0.')]
    private int $quantity = 1;

    #[ORM\Column(length: 140, nullable: true)]
    private ?string $supplier = null;

    #[ORM\Column]
    private \DateTimeImmutable $receivedAt;

    public function __construct()
    {
        $this->receivedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getItem(): ?PharmacyItem
    {
        return $this->item;
    }

    public function setItem(?PharmacyItem $item): static
    {
        $this->item = $item;

        return $this;
    }

    public function getBatchNumber(): ?string
    {
        return $this->batchNumber;
    }

    public function setBatchNumber(?string $batchNumber): static
    {
        $this->batchNumber = $batchNumber;

        return $this;
    }

    public function getExpiryDate(): ?\DateTimeImmutable
    {
        return $this->expiryDate;
    }

    public function setExpiryDate(?\DateTimeImmutable $expiryDate): static
    {
        $this->expiryDate = $expiryDate;

        return $this;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getSupplier(): ?string
    {
        return $this->supplier;
    }

    public function setSupplier(?string $supplier): static
    {
        $this->supplier = $supplier;

        return $this;
    }

    public function getReceivedAt(): \DateTimeImmutable
    {
        return $this->receivedAt;
    }

    public function setReceivedAt(\DateTimeImmutable $receivedAt): static
    {
        $this->receivedAt = $receivedAt;

        return $this;
    }
}
