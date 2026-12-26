<?php

namespace App\Entity;

use App\Repository\ClinicalScaleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClinicalScaleRepository::class)]
#[ORM\Table(name: 'nursing_clinical_scale')]
class ClinicalScale
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Seleccione la escala clínica.')]
    private ?string $scaleName = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese el puntaje obtenido.')]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: 'El puntaje debe estar entre 0 y 100.')]
    private ?int $score = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese la interpretación o nivel de riesgo.')]
    private ?string $interpretation = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el responsable.')]
    private ?string $recordedBy = null;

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

    public function getScaleName(): ?string
    {
        return $this->scaleName;
    }

    public function setScaleName(?string $scaleName): static
    {
        $this->scaleName = $scaleName;

        return $this;
    }

    public function getScore(): ?int
    {
        return $this->score;
    }

    public function setScore(?int $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getInterpretation(): ?string
    {
        return $this->interpretation;
    }

    public function setInterpretation(?string $interpretation): static
    {
        $this->interpretation = $interpretation;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }

    public function getRecordedBy(): ?string
    {
        return $this->recordedBy;
    }

    public function setRecordedBy(?string $recordedBy): static
    {
        $this->recordedBy = $recordedBy;

        return $this;
    }

    public function getRecordedAt(): \DateTimeImmutable
    {
        return $this->recordedAt;
    }

    public function setRecordedAt(\DateTimeImmutable $recordedAt): static
    {
        $this->recordedAt = $recordedAt;

        return $this;
    }
}
