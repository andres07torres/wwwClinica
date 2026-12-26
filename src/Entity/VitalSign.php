<?php

namespace App\Entity;

use App\Repository\VitalSignRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VitalSignRepository::class)]
#[ORM\Table(name: 'nursing_vital_sign')]
class VitalSign
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 40)]
    #[Assert\NotBlank(message: 'Seleccione el nivel de triaje.')]
    private string $triageLevel = 'Nivel IV - Menos urgente';

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull(message: 'Ingrese la temperatura.')]
    #[Assert\Range(min: 30, max: 45, notInRangeMessage: 'La temperatura debe estar entre 30 y 45 °C.')]
    private ?float $temperature = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese la presión sistólica.')]
    #[Assert\Range(min: 40, max: 300, notInRangeMessage: 'Presión sistólica inválida.')]
    private ?int $systolicBp = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese la presión diastólica.')]
    #[Assert\Range(min: 20, max: 200, notInRangeMessage: 'Presión diastólica inválida.')]
    private ?int $diastolicBp = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese la frecuencia cardíaca.')]
    #[Assert\Range(min: 20, max: 250, notInRangeMessage: 'Frecuencia cardíaca inválida.')]
    private ?int $heartRate = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese la frecuencia respiratoria.')]
    #[Assert\Range(min: 5, max: 80, notInRangeMessage: 'Frecuencia respiratoria inválida.')]
    private ?int $respiratoryRate = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Ingrese la saturación de oxígeno.')]
    #[Assert\Range(min: 40, max: 100, notInRangeMessage: 'SpO2 debe estar entre 40% y 100%.')]
    private ?int $spo2 = null;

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

    public function getTriageLevel(): string
    {
        return $this->triageLevel;
    }

    public function setTriageLevel(string $triageLevel): static
    {
        $this->triageLevel = $triageLevel;

        return $this;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(?float $temperature): static
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function getSystolicBp(): ?int
    {
        return $this->systolicBp;
    }

    public function setSystolicBp(?int $systolicBp): static
    {
        $this->systolicBp = $systolicBp;

        return $this;
    }

    public function getDiastolicBp(): ?int
    {
        return $this->diastolicBp;
    }

    public function setDiastolicBp(?int $diastolicBp): static
    {
        $this->diastolicBp = $diastolicBp;

        return $this;
    }

    public function getHeartRate(): ?int
    {
        return $this->heartRate;
    }

    public function setHeartRate(?int $heartRate): static
    {
        $this->heartRate = $heartRate;

        return $this;
    }

    public function getRespiratoryRate(): ?int
    {
        return $this->respiratoryRate;
    }

    public function setRespiratoryRate(?int $respiratoryRate): static
    {
        $this->respiratoryRate = $respiratoryRate;

        return $this;
    }

    public function getSpo2(): ?int
    {
        return $this->spo2;
    }

    public function setSpo2(?int $spo2): static
    {
        $this->spo2 = $spo2;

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
