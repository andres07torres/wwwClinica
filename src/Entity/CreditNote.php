<?php

namespace App\Entity;

use App\Repository\CreditNoteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CreditNoteRepository::class)]
#[ORM\Table(name: 'billing_credit_note')]
class CreditNote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $creditNoteNumber = null;

    #[ORM\ManyToOne(targetEntity: ElectronicInvoice::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione la factura electrónica asociada.')]
    private ?ElectronicInvoice $invoice = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Ingrese el motivo de la nota de crédito.')]
    private ?string $reason = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el monto de la nota de crédito.')]
    #[Assert\Positive(message: 'El monto debe ser mayor a 0.')]
    private ?float $amount = null;

    #[ORM\Column(length: 30)]
    private string $status = 'Emitida';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese quien emite la nota de crédito.')]
    private ?string $issuedBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $issuedAt;

    public function __construct()
    {
        $this->issuedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreditNoteNumber(): ?string
    {
        return $this->creditNoteNumber;
    }

    public function setCreditNoteNumber(string $creditNoteNumber): static
    {
        $this->creditNoteNumber = $creditNoteNumber;

        return $this;
    }

    public function getInvoice(): ?ElectronicInvoice
    {
        return $this->invoice;
    }

    public function setInvoice(?ElectronicInvoice $invoice): static
    {
        $this->invoice = $invoice;

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): static
    {
        $this->amount = $amount;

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

    public function getIssuedBy(): ?string
    {
        return $this->issuedBy;
    }

    public function setIssuedBy(?string $issuedBy): static
    {
        $this->issuedBy = $issuedBy;

        return $this;
    }

    public function getIssuedAt(): \DateTimeImmutable
    {
        return $this->issuedAt;
    }

    public function setIssuedAt(\DateTimeImmutable $issuedAt): static
    {
        $this->issuedAt = $issuedAt;

        return $this;
    }
}
