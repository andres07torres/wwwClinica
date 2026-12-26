<?php

namespace App\Entity;

use App\Repository\ElectronicInvoiceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ElectronicInvoiceRepository::class)]
#[ORM\Table(name: 'billing_electronic_invoice')]
class ElectronicInvoice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    private ?string $invoiceNumber = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank(message: 'Ingrese la razón social o nombre del cliente.')]
    private ?string $customerName = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Ingrese el RUC / Cédula del cliente.')]
    private ?string $customerDocument = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el subtotal.')]
    #[Assert\Positive(message: 'El subtotal debe ser mayor a 0.')]
    private ?float $subtotal = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El impuesto debe ser mayor o igual a 0.')]
    private float $taxAmount = 0.0;

    #[ORM\Column(type: 'float')]
    private float $total = 0.0;

    #[ORM\Column(length: 30)]
    private string $authStatus = 'Autorizada';

    #[ORM\Column(length: 80)]
    private ?string $authorizationKey = null;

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

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(string $invoiceNumber): static
    {
        $this->invoiceNumber = $invoiceNumber;

        return $this;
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

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function setCustomerName(?string $customerName): static
    {
        $this->customerName = $customerName;

        return $this;
    }

    public function getCustomerDocument(): ?string
    {
        return $this->customerDocument;
    }

    public function setCustomerDocument(?string $customerDocument): static
    {
        $this->customerDocument = $customerDocument;

        return $this;
    }

    public function getSubtotal(): ?float
    {
        return $this->subtotal;
    }

    public function setSubtotal(?float $subtotal): static
    {
        $this->subtotal = $subtotal;

        return $this;
    }

    public function getTaxAmount(): float
    {
        return $this->taxAmount;
    }

    public function setTaxAmount(float $taxAmount): static
    {
        $this->taxAmount = $taxAmount;

        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): static
    {
        $this->total = $total;

        return $this;
    }

    public function getAuthStatus(): string
    {
        return $this->authStatus;
    }

    public function setAuthStatus(string $authStatus): static
    {
        $this->authStatus = $authStatus;

        return $this;
    }

    public function getAuthorizationKey(): ?string
    {
        return $this->authorizationKey;
    }

    public function setAuthorizationKey(string $authorizationKey): static
    {
        $this->authorizationKey = $authorizationKey;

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
