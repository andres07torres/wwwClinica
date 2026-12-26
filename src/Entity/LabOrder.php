<?php

namespace App\Entity;

use App\Repository\LabOrderRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LabOrderRepository::class)]
#[ORM\Table(name: 'lab_order')]
class LabOrder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $orderCode = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Seleccione un paciente.')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Seleccione la categoría del examen.')]
    private ?string $category = 'Laboratorio clínico';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Ingrese el nombre del examen o estudio.')]
    private ?string $examName = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Seleccione la prioridad.')]
    private ?string $priority = 'Rutina';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Ingrese el médico solicitante.')]
    private ?string $requestedBy = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $clinicalNotes = null;

    #[ORM\Column(length: 30)]
    private string $status = 'Solicitada';

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $sampleCode = null;

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $sampleType = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $sampleCollectedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $sampleCollectedAt = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $resultValue = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $referenceRange = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resultSummary = null;

    #[ORM\Column]
    private bool $isCritical = false;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $reportedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $reportedAt = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $modality = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $studyUid = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pacsUrl = null;

    #[ORM\Column]
    private bool $criticalAcknowledged = false;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $criticalAcknowledgedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $criticalAcknowledgedAt = null;

    #[ORM\Column]
    private \DateTimeImmutable $orderedAt;

    public function __construct()
    {
        $this->orderedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderCode(): ?string
    {
        return $this->orderCode;
    }

    public function setOrderCode(string $orderCode): static
    {
        $this->orderCode = $orderCode;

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

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getExamName(): ?string
    {
        return $this->examName;
    }

    public function setExamName(?string $examName): static
    {
        $this->examName = $examName;

        return $this;
    }

    public function getPriority(): ?string
    {
        return $this->priority;
    }

    public function setPriority(?string $priority): static
    {
        $this->priority = $priority;

        return $this;
    }

    public function getRequestedBy(): ?string
    {
        return $this->requestedBy;
    }

    public function setRequestedBy(?string $requestedBy): static
    {
        $this->requestedBy = $requestedBy;

        return $this;
    }

    public function getClinicalNotes(): ?string
    {
        return $this->clinicalNotes;
    }

    public function setClinicalNotes(?string $clinicalNotes): static
    {
        $this->clinicalNotes = $clinicalNotes;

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

    public function getSampleCode(): ?string
    {
        return $this->sampleCode;
    }

    public function setSampleCode(?string $sampleCode): static
    {
        $this->sampleCode = $sampleCode;

        return $this;
    }

    public function getSampleType(): ?string
    {
        return $this->sampleType;
    }

    public function setSampleType(?string $sampleType): static
    {
        $this->sampleType = $sampleType;

        return $this;
    }

    public function getSampleCollectedBy(): ?string
    {
        return $this->sampleCollectedBy;
    }

    public function setSampleCollectedBy(?string $sampleCollectedBy): static
    {
        $this->sampleCollectedBy = $sampleCollectedBy;

        return $this;
    }

    public function getSampleCollectedAt(): ?\DateTimeImmutable
    {
        return $this->sampleCollectedAt;
    }

    public function setSampleCollectedAt(?\DateTimeImmutable $sampleCollectedAt): static
    {
        $this->sampleCollectedAt = $sampleCollectedAt;

        return $this;
    }

    public function getResultValue(): ?string
    {
        return $this->resultValue;
    }

    public function setResultValue(?string $resultValue): static
    {
        $this->resultValue = $resultValue;

        return $this;
    }

    public function getReferenceRange(): ?string
    {
        return $this->referenceRange;
    }

    public function setReferenceRange(?string $referenceRange): static
    {
        $this->referenceRange = $referenceRange;

        return $this;
    }

    public function getResultSummary(): ?string
    {
        return $this->resultSummary;
    }

    public function setResultSummary(?string $resultSummary): static
    {
        $this->resultSummary = $resultSummary;

        return $this;
    }

    public function isCritical(): bool
    {
        return $this->isCritical;
    }

    public function setIsCritical(bool $isCritical): static
    {
        $this->isCritical = $isCritical;

        return $this;
    }

    public function getReportedBy(): ?string
    {
        return $this->reportedBy;
    }

    public function setReportedBy(?string $reportedBy): static
    {
        $this->reportedBy = $reportedBy;

        return $this;
    }

    public function getReportedAt(): ?\DateTimeImmutable
    {
        return $this->reportedAt;
    }

    public function setReportedAt(?\DateTimeImmutable $reportedAt): static
    {
        $this->reportedAt = $reportedAt;

        return $this;
    }

    public function getModality(): ?string
    {
        return $this->modality;
    }

    public function setModality(?string $modality): static
    {
        $this->modality = $modality;

        return $this;
    }

    public function getStudyUid(): ?string
    {
        return $this->studyUid;
    }

    public function setStudyUid(?string $studyUid): static
    {
        $this->studyUid = $studyUid;

        return $this;
    }

    public function getPacsUrl(): ?string
    {
        return $this->pacsUrl;
    }

    public function setPacsUrl(?string $pacsUrl): static
    {
        $this->pacsUrl = $pacsUrl;

        return $this;
    }

    public function isCriticalAcknowledged(): bool
    {
        return $this->criticalAcknowledged;
    }

    public function setCriticalAcknowledged(bool $criticalAcknowledged): static
    {
        $this->criticalAcknowledged = $criticalAcknowledged;

        return $this;
    }

    public function getCriticalAcknowledgedBy(): ?string
    {
        return $this->criticalAcknowledgedBy;
    }

    public function setCriticalAcknowledgedBy(?string $criticalAcknowledgedBy): static
    {
        $this->criticalAcknowledgedBy = $criticalAcknowledgedBy;

        return $this;
    }

    public function getCriticalAcknowledgedAt(): ?\DateTimeImmutable
    {
        return $this->criticalAcknowledgedAt;
    }

    public function setCriticalAcknowledgedAt(?\DateTimeImmutable $criticalAcknowledgedAt): static
    {
        $this->criticalAcknowledgedAt = $criticalAcknowledgedAt;

        return $this;
    }

    public function getOrderedAt(): \DateTimeImmutable
    {
        return $this->orderedAt;
    }

    public function setOrderedAt(\DateTimeImmutable $orderedAt): static
    {
        $this->orderedAt = $orderedAt;

        return $this;
    }

    public function isImagingStudy(): bool
    {
        return $this->category !== null && $this->category !== 'Laboratorio clínico';
    }
}
