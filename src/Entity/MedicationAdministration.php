<?php

namespace App\Entity;

use App\Repository\MedicationAdministrationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MedicationAdministrationRepository::class)]
#[ORM\Table(name: 'nursing_mar')]
class MedicationAdministration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el medicamento.')]
    private ?string $medicationName = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese la dosis administrada.')]
    private ?string $dose = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Seleccione la vía de administración.')]
    private string $route = 'Oral';

    #[ORM\Column(length: 30)]
    private string $status = 'Administrada';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese quien administra el medicamento.')]
    private ?string $administeredBy = null;

    #[ORM\Column]
    private \DateTimeImmutable $administeredAt;

    public function __construct()
    {
        $this->administeredAt = new \DateTimeImmutable();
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

    public function getMedicationName(): ?string
    {
        return $this->medicationName;
    }

    public function setMedicationName(?string $medicationName): static
    {
        $this->medicationName = $medicationName;

        return $this;
    }

    public function getDose(): ?string
    {
        return $this->dose;
    }

    public function setDose(?string $dose): static
    {
        $this->dose = $dose;

        return $this;
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function setRoute(string $route): static
    {
        $this->route = $route;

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

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getAdministeredBy(): ?string
    {
        return $this->administeredBy;
    }

    public function setAdministeredBy(?string $administeredBy): static
    {
        $this->administeredBy = $administeredBy;

        return $this;
    }

    public function getAdministeredAt(): \DateTimeImmutable
    {
        return $this->administeredAt;
    }

    public function setAdministeredAt(\DateTimeImmutable $administeredAt): static
    {
        $this->administeredAt = $administeredAt;

        return $this;
    }
}
