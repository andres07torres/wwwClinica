<?php

namespace App\Entity;

use App\Repository\ClinicalDiagnosisRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClinicalDiagnosisRepository::class)]
class ClinicalDiagnosis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 15)]
    private string $codeSystem = 'CIE-10';

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Ingrese el código CIE.')]
    private ?string $code = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank(message: 'Ingrese la descripción del diagnóstico.')]
    private ?string $description = null;

    #[ORM\Column(length: 25)]
    private string $diagnosisType = 'Definitivo';

    #[ORM\Column(options: ['default' => true])]
    private bool $isPrimary = true;

    #[ORM\Column]
    private \DateTimeImmutable $recordedAt;

    public function __construct()
    {
        $this->recordedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCodeSystem(): string
    {
        return $this->codeSystem;
    }

    public function setCodeSystem(string $codeSystem): static
    {
        $this->codeSystem = $codeSystem;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = strtoupper(trim($code));

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = trim($description);

        return $this;
    }

    public function getDiagnosisType(): string
    {
        return $this->diagnosisType;
    }

    public function setDiagnosisType(string $diagnosisType): static
    {
        $this->diagnosisType = $diagnosisType;

        return $this;
    }

    public function isPrimary(): bool
    {
        return $this->isPrimary;
    }

    public function setIsPrimary(bool $isPrimary): static
    {
        $this->isPrimary = $isPrimary;

        return $this;
    }

    public function getRecordedAt(): \DateTimeImmutable
    {
        return $this->recordedAt;
    }
}
