<?php

namespace App\Entity;

use App\Repository\ClinicalAnamnesisRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClinicalAnamnesisRepository::class)]
class ClinicalAnamnesis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el médico tratante.')]
    private ?string $doctorName = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el motivo de consulta.')]
    private ?string $chiefComplaint = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Describa la enfermedad actual.')]
    private ?string $currentIllness = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $systemsReview = null;

    #[ORM\Column]
    private \DateTimeImmutable $recordedAt;

    #[ORM\Column(options: ['default' => false])]
    private bool $isSigned = false;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $signedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $signedAt = null;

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

    public function getDoctorName(): ?string
    {
        return $this->doctorName;
    }

    public function setDoctorName(string $doctorName): static
    {
        $this->doctorName = trim($doctorName);

        return $this;
    }

    public function getChiefComplaint(): ?string
    {
        return $this->chiefComplaint;
    }

    public function setChiefComplaint(string $chiefComplaint): static
    {
        $this->chiefComplaint = trim($chiefComplaint);

        return $this;
    }

    public function getCurrentIllness(): ?string
    {
        return $this->currentIllness;
    }

    public function setCurrentIllness(string $currentIllness): static
    {
        $this->currentIllness = trim($currentIllness);

        return $this;
    }

    public function getSystemsReview(): ?string
    {
        return $this->systemsReview;
    }

    public function setSystemsReview(?string $systemsReview): static
    {
        $this->systemsReview = $systemsReview !== null ? trim($systemsReview) : null;

        return $this;
    }

    public function getRecordedAt(): \DateTimeImmutable
    {
        return $this->recordedAt;
    }

    public function isSigned(): bool
    {
        return $this->isSigned;
    }

    public function setIsSigned(bool $isSigned): static
    {
        $this->isSigned = $isSigned;

        return $this;
    }

    public function getSignedBy(): ?string
    {
        return $this->signedBy;
    }

    public function setSignedBy(?string $signedBy): static
    {
        $this->signedBy = $signedBy;

        return $this;
    }

    public function getSignedAt(): ?\DateTimeImmutable
    {
        return $this->signedAt;
    }

    public function setSignedAt(?\DateTimeImmutable $signedAt): static
    {
        $this->signedAt = $signedAt;

        return $this;
    }
}
