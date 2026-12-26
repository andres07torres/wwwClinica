<?php

namespace App\Entity;

use App\Repository\BillingPaymentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BillingPaymentRepository::class)]
#[ORM\Table(name: 'billing_payment')]
class BillingPayment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $receiptNumber = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el concepto del cobro.')]
    private ?string $concept = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese el monto total.')]
    #[Assert\Positive(message: 'El monto total debe ser mayor a 0.')]
    private ?float $totalAmount = null;

    #[ORM\Column(type: 'float')]
    #[Assert\PositiveOrZero(message: 'El copago debe ser mayor o igual a 0.')]
    private float $copayAmount = 0.0;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Seleccione el medio de pago.')]
    private string $paymentMethod = 'Efectivo';

    #[ORM\Column(length: 30)]
    private string $status = 'Pagado';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el cajero o responsable.')]
    private ?string $cashierName = null;

    #[ORM\Column]
    private \DateTimeImmutable $paidAt;

    public function __construct()
    {
        $this->paidAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReceiptNumber(): ?string
    {
        return $this->receiptNumber;
    }

    public function setReceiptNumber(string $receiptNumber): static
    {
        $this->receiptNumber = $receiptNumber;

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

    public function getConcept(): ?string
    {
        return $this->concept;
    }

    public function setConcept(?string $concept): static
    {
        $this->concept = $concept;

        return $this;
    }

    public function getTotalAmount(): ?float
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(?float $totalAmount): static
    {
        $this->totalAmount = $totalAmount;

        return $this;
    }

    public function getCopayAmount(): float
    {
        return $this->copayAmount;
    }

    public function setCopayAmount(float $copayAmount): static
    {
        $this->copayAmount = $copayAmount;

        return $this;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(string $paymentMethod): static
    {
        $this->paymentMethod = $paymentMethod;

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

    public function getCashierName(): ?string
    {
        return $this->cashierName;
    }

    public function setCashierName(?string $cashierName): static
    {
        $this->cashierName = $cashierName;

        return $this;
    }

    public function getPaidAt(): \DateTimeImmutable
    {
        return $this->paidAt;
    }

    public function setPaidAt(\DateTimeImmutable $paidAt): static
    {
        $this->paidAt = $paidAt;

        return $this;
    }
}
