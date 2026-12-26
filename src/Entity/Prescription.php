<?php

namespace App\Entity;

use App\Repository\PrescriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PrescriptionRepository::class)]
class Prescription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 24)]
    private ?string $prescriptionCode = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el médico prescriptor.')]
    private ?string $doctorName = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank(message: 'Ingrese el medicamento y concentración.')]
    private ?string $medication = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese la dosis.')]
    private ?string $dosage = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese la frecuencia.')]
    private ?string $frequency = null;

    #[ORM\Column]
    #[Assert\Positive(message: 'La duración debe ser mayor a cero.')]
    private int $durationDays = 7;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $instructions = null;

    #[ORM\Column(length: 25)]
    private string $validationStatus = 'Pendiente';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $validationNotes = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $validatedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $validatedAt = null;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?self $renewedFrom = null;

    #[ORM\Column]
    private \DateTimeImmutable $prescribedAt;

    #[ORM\Column(options: ['default' => false])]
    private bool $isDigitallySigned = false;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $digitalSignerCn = null;

    #[ORM\Column(length: 128, nullable: true)]
    private ?string $digitalSignatureHash = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $digitallySignedAt = null;

    public function __construct()
    {
        $this->prescribedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrescriptionCode(): ?string
    {
        return $this->prescriptionCode;
    }

    public function setPrescriptionCode(string $prescriptionCode): static
    {
        $this->prescriptionCode = $prescriptionCode;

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

    public function getDoctorName(): ?string
    {
        return $this->doctorName;
    }

    public function setDoctorName(string $doctorName): static
    {
        $this->doctorName = trim($doctorName);

        return $this;
    }

    public function getMedication(): ?string
    {
        return $this->medication;
    }

    public function setMedication(string $medication): static
    {
        $this->medication = trim($medication);

        return $this;
    }

    public function getDosage(): ?string
    {
        return $this->dosage;
    }

    public function setDosage(string $dosage): static
    {
        $this->dosage = trim($dosage);

        return $this;
    }

    public function getFrequency(): ?string
    {
        return $this->frequency;
    }

    public function setFrequency(string $frequency): static
    {
        $this->frequency = trim($frequency);

        return $this;
    }

    public function getDurationDays(): int
    {
        return $this->durationDays;
    }

    public function setDurationDays(int $durationDays): static
    {
        $this->durationDays = $durationDays;

        return $this;
    }

    public function getInstructions(): ?string
    {
        return $this->instructions;
    }

    public function setInstructions(?string $instructions): static
    {
        $this->instructions = $instructions !== null ? trim($instructions) : null;

        return $this;
    }

    public function getValidationStatus(): string
    {
        return $this->validationStatus;
    }

    public function setValidationStatus(string $validationStatus): static
    {
        $this->validationStatus = $validationStatus;

        return $this;
    }

    public function getValidationNotes(): ?string
    {
        return $this->validationNotes;
    }

    public function setValidationNotes(?string $validationNotes): static
    {
        $this->validationNotes = $validationNotes !== null ? trim($validationNotes) : null;

        return $this;
    }

    public function getValidatedBy(): ?string
    {
        return $this->validatedBy;
    }

    public function setValidatedBy(?string $validatedBy): static
    {
        $this->validatedBy = $validatedBy;

        return $this;
    }

    public function getValidatedAt(): ?\DateTimeImmutable
    {
        return $this->validatedAt;
    }

    public function setValidatedAt(?\DateTimeImmutable $validatedAt): static
    {
        $this->validatedAt = $validatedAt;

        return $this;
    }

    public function getRenewedFrom(): ?self
    {
        return $this->renewedFrom;
    }

    public function setRenewedFrom(?self $renewedFrom): static
    {
        $this->renewedFrom = $renewedFrom;

        return $this;
    }

    public function getPrescribedAt(): \DateTimeImmutable
    {
        return $this->prescribedAt;
    }

    public function isDigitallySigned(): bool
    {
        return $this->isDigitallySigned;
    }

    public function setIsDigitallySigned(bool $isDigitallySigned): static
    {
        $this->isDigitallySigned = $isDigitallySigned;

        return $this;
    }

    public function getDigitalSignerCn(): ?string
    {
        return $this->digitalSignerCn;
    }

    public function setDigitalSignerCn(?string $digitalSignerCn): static
    {
        $this->digitalSignerCn = $digitalSignerCn;

        return $this;
    }

    public function getDigitalSignatureHash(): ?string
    {
        return $this->digitalSignatureHash;
    }

    public function setDigitalSignatureHash(?string $digitalSignatureHash): static
    {
        $this->digitalSignatureHash = $digitalSignatureHash;

        return $this;
    }

    public function getDigitallySignedAt(): ?\DateTimeImmutable
    {
        return $this->digitallySignedAt;
    }

    public function setDigitallySignedAt(?\DateTimeImmutable $digitallySignedAt): static
    {
        $this->digitallySignedAt = $digitallySignedAt;

        return $this;
    }
}
