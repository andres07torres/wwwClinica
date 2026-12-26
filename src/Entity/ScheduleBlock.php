<?php

namespace App\Entity;

use App\Repository\ScheduleBlockRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ScheduleBlockRepository::class)]
class ScheduleBlock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el nombre del profesional o consultorio.')]
    private ?string $doctorName = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese la especialidad.')]
    private ?string $specialty = null;

    #[ORM\Column(length: 30)]
    private string $blockType = 'Horario regular';

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'Seleccione la fecha.')]
    private ?\DateTimeImmutable $blockDate = null;

    #[ORM\Column(length: 10)]
    #[Assert\NotBlank(message: 'Ingrese la hora de inicio.')]
    private string $startTime = '08:00';

    #[ORM\Column(length: 10)]
    #[Assert\NotBlank(message: 'Ingrese la hora de fin.')]
    private string $endTime = '17:00';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reason = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;

    public function __construct()
    {
        $this->blockDate = new \DateTimeImmutable('today');
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getSpecialty(): ?string
    {
        return $this->specialty;
    }

    public function setSpecialty(string $specialty): static
    {
        $this->specialty = trim($specialty);

        return $this;
    }

    public function getBlockType(): string
    {
        return $this->blockType;
    }

    public function setBlockType(string $blockType): static
    {
        $this->blockType = $blockType;

        return $this;
    }

    public function getBlockDate(): ?\DateTimeImmutable
    {
        return $this->blockDate;
    }

    public function setBlockDate(?\DateTimeImmutable $blockDate): static
    {
        $this->blockDate = $blockDate;

        return $this;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function setStartTime(string $startTime): static
    {
        $this->startTime = trim($startTime);

        return $this;
    }

    public function getEndTime(): string
    {
        return $this->endTime;
    }

    public function setEndTime(string $endTime): static
    {
        $this->endTime = trim($endTime);

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason !== null ? trim($reason) : null;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }
}
