<?php

namespace App\Entity;

use App\Repository\NursingEvolutionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: NursingEvolutionRepository::class)]
#[ORM\Table(name: 'nursing_evolution')]
class NursingEvolution
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Seleccione el turno.')]
    private string $shift = 'Mañana';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese el estado general del paciente.')]
    private ?string $patientCondition = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Describa las intervenciones de enfermería.')]
    private ?string $interventions = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el profesional de enfermería.')]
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

    public function getShift(): string
    {
        return $this->shift;
    }

    public function setShift(string $shift): static
    {
        $this->shift = $shift;

        return $this;
    }

    public function getPatientCondition(): ?string
    {
        return $this->patientCondition;
    }

    public function setPatientCondition(?string $patientCondition): static
    {
        $this->patientCondition = $patientCondition;

        return $this;
    }

    public function getInterventions(): ?string
    {
        return $this->interventions;
    }

    public function setInterventions(?string $interventions): static
    {
        $this->interventions = $interventions;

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
