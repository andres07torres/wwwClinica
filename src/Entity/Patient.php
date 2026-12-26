<?php

namespace App\Entity;

use App\Repository\PatientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PatientRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_PATIENT_NHC', fields: ['nhc'])]
#[UniqueEntity(fields: ['nhc'], message: 'Este número de historia (NHC) ya está asignado a otro paciente.')]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 24, nullable: true)]
    private ?string $nhc = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Seleccione el tipo de documento.')]
    private string $documentType = 'Cédula';

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'Ingrese el número de documento.')]
    private ?string $documentNumber = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese los nombres.')]
    private ?string $firstName = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'Ingrese los apellidos.')]
    private ?string $lastName = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(length: 20)]
    private string $gender = 'Femenino';

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $bloodType = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 180, nullable: true)]
    #[Assert\Email(message: 'Ingrese un correo válido.')]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $emergencyContactName = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $emergencyContactPhone = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?self $mergedInto = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /**
     * @var Collection<int, PatientConsent>
     */
    #[ORM\OneToMany(mappedBy: 'patient', targetEntity: PatientConsent::class)]
    private Collection $consents;

    /**
     * @var Collection<int, PatientInsurance>
     */
    #[ORM\OneToMany(mappedBy: 'patient', targetEntity: PatientInsurance::class)]
    private Collection $insurances;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->consents = new ArrayCollection();
        $this->insurances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNhc(): ?string
    {
        return $this->nhc;
    }

    public function setNhc(?string $nhc): static
    {
        $this->nhc = $nhc !== null && trim($nhc) !== '' ? strtoupper(trim($nhc)) : null;

        return $this;
    }

    public function getDocumentType(): string
    {
        return $this->documentType;
    }

    public function setDocumentType(string $documentType): static
    {
        $this->documentType = $documentType;

        return $this;
    }

    public function getDocumentNumber(): ?string
    {
        return $this->documentNumber;
    }

    public function setDocumentNumber(string $documentNumber): static
    {
        $this->documentNumber = trim($documentNumber);

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = trim($firstName);

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = trim($lastName);

        return $this;
    }

    public function getFullName(): string
    {
        return trim(($this->firstName ?? '').' '.($this->lastName ?? ''));
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getBloodType(): ?string
    {
        return $this->bloodType;
    }

    public function setBloodType(?string $bloodType): static
    {
        $this->bloodType = $bloodType;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone !== null ? trim($phone) : null;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email !== null && trim($email) !== '' ? mb_strtolower(trim($email)) : null;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address !== null ? trim($address) : null;

        return $this;
    }

    public function getEmergencyContactName(): ?string
    {
        return $this->emergencyContactName;
    }

    public function setEmergencyContactName(?string $emergencyContactName): static
    {
        $this->emergencyContactName = $emergencyContactName !== null ? trim($emergencyContactName) : null;

        return $this;
    }

    public function getEmergencyContactPhone(): ?string
    {
        return $this->emergencyContactPhone;
    }

    public function setEmergencyContactPhone(?string $emergencyContactPhone): static
    {
        $this->emergencyContactPhone = $emergencyContactPhone !== null ? trim($emergencyContactPhone) : null;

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

    public function getMergedInto(): ?self
    {
        return $this->mergedInto;
    }

    public function setMergedInto(?self $mergedInto): static
    {
        $this->mergedInto = $mergedInto;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * @return Collection<int, PatientConsent>
     */
    public function getConsents(): Collection
    {
        return $this->consents;
    }

    /**
     * @return Collection<int, PatientInsurance>
     */
    public function getInsurances(): Collection
    {
        return $this->insurances;
    }
}
