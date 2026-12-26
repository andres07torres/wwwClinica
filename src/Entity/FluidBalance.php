<?php

namespace App\Entity;

use App\Repository\FluidBalanceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FluidBalanceRepository::class)]
#[ORM\Table(name: 'nursing_fluid_balance')]
class FluidBalance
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

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El valor debe ser mayor o igual a 0.')]
    private int $intakeOralMl = 0;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El valor debe ser mayor o igual a 0.')]
    private int $intakeIvMl = 0;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El valor debe ser mayor o igual a 0.')]
    private int $outputUrineMl = 0;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'El valor debe ser mayor o igual a 0.')]
    private int $outputOtherMl = 0;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el responsable del registro.')]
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

    public function getIntakeOralMl(): int
    {
        return $this->intakeOralMl;
    }

    public function setIntakeOralMl(int $intakeOralMl): static
    {
        $this->intakeOralMl = $intakeOralMl;

        return $this;
    }

    public function getIntakeIvMl(): int
    {
        return $this->intakeIvMl;
    }

    public function setIntakeIvMl(int $intakeIvMl): static
    {
        $this->intakeIvMl = $intakeIvMl;

        return $this;
    }

    public function getOutputUrineMl(): int
    {
        return $this->outputUrineMl;
    }

    public function setOutputUrineMl(int $outputUrineMl): static
    {
        $this->outputUrineMl = $outputUrineMl;

        return $this;
    }

    public function getOutputOtherMl(): int
    {
        return $this->outputOtherMl;
    }

    public function setOutputOtherMl(int $outputOtherMl): static
    {
        $this->outputOtherMl = $outputOtherMl;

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

    public function getTotalIntakeMl(): int
    {
        return $this->intakeOralMl + $this->intakeIvMl;
    }

    public function getTotalOutputMl(): int
    {
        return $this->outputUrineMl + $this->outputOtherMl;
    }

    public function getNetBalanceMl(): int
    {
        return $this->getTotalIntakeMl() - $this->getTotalOutputMl();
    }
}
