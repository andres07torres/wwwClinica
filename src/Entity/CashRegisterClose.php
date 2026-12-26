<?php

namespace App\Entity;

use App\Repository\CashRegisterCloseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CashRegisterCloseRepository::class)]
#[ORM\Table(name: 'billing_cash_close')]
class CashRegisterClose
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $closeCode = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Seleccione el turno de caja.')]
    private string $shift = 'Diario';

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El fondo inicial debe ser mayor o igual a 0.')]
    private float $openingAmount = 0.0;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El total en efectivo debe ser mayor o igual a 0.')]
    private float $cashTotal = 0.0;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El total en tarjeta debe ser mayor o igual a 0.')]
    private float $cardTotal = 0.0;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El total en transferencia debe ser mayor o igual a 0.')]
    private float $transferTotal = 0.0;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El monto arqueado debe ser mayor o igual a 0.')]
    private float $declaredAmount = 0.0;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el responsable del cierre.')]
    private ?string $closedBy = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column]
    private \DateTimeImmutable $closedAt;

    public function __construct()
    {
        $this->closedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCloseCode(): ?string
    {
        return $this->closeCode;
    }

    public function setCloseCode(string $closeCode): static
    {
        $this->closeCode = $closeCode;

        return $this;
    }

    public function getShift(): string
    {
        return $this->shift;
    }

    public function setShift(string $shift): static
    {
        $this->shift = $shift;

        return $this;
    }

    public function getOpeningAmount(): float
    {
        return $this->openingAmount;
    }

    public function setOpeningAmount(float $openingAmount): static
    {
        $this->openingAmount = $openingAmount;

        return $this;
    }

    public function getCashTotal(): float
    {
        return $this->cashTotal;
    }

    public function setCashTotal(float $cashTotal): static
    {
        $this->cashTotal = $cashTotal;

        return $this;
    }

    public function getCardTotal(): float
    {
        return $this->cardTotal;
    }

    public function setCardTotal(float $cardTotal): static
    {
        $this->cardTotal = $cardTotal;

        return $this;
    }

    public function getTransferTotal(): float
    {
        return $this->transferTotal;
    }

    public function setTransferTotal(float $transferTotal): static
    {
        $this->transferTotal = $transferTotal;

        return $this;
    }

    public function getDeclaredAmount(): float
    {
        return $this->declaredAmount;
    }

    public function setDeclaredAmount(float $declaredAmount): static
    {
        $this->declaredAmount = $declaredAmount;

        return $this;
    }

    public function getClosedBy(): ?string
    {
        return $this->closedBy;
    }

    public function setClosedBy(?string $closedBy): static
    {
        $this->closedBy = $closedBy;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getClosedAt(): \DateTimeImmutable
    {
        return $this->closedAt;
    }

    public function setClosedAt(\DateTimeImmutable $closedAt): static
    {
        $this->closedAt = $closedAt;

        return $this;
    }

    public function getExpectedTotal(): float
    {
        return $this->openingAmount + $this->cashTotal + $this->cardTotal + $this->transferTotal;
    }

    public function getDifferenceAmount(): float
    {
        return $this->declaredAmount - $this->getExpectedTotal();
    }
}
