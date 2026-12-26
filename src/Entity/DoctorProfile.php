<?php

namespace App\Entity;

use App\Repository\DoctorProfileRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DoctorProfileRepository::class)]
#[ORM\Table(name: 'config_doctor_profile')]
class DoctorProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 140)]
    #[Assert\NotBlank(message: 'Ingrese el nombre completo del médico.')]
    private ?string $fullName = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Seleccione la especialidad.')]
    private ?string $specialty = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Ingrese el registro o matrícula profesional.')]
    private ?string $licenseNumber = null;

    #[ORM\ManyToOne(targetEntity: ClinicLocation::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?ClinicLocation $location = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 140, nullable: true)]
    #[Assert\Email(message: 'Ingrese un correo válido.')]
    private ?string $email = null;

    #[ORM\Column]
    private bool $isActive = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getSpecialty(): ?string
    {
        return $this->specialty;
    }

    public function setSpecialty(?string $specialty): static
    {
        $this->specialty = $specialty;

        return $this;
    }

    public function getLicenseNumber(): ?string
    {
        return $this->licenseNumber;
    }

    public function setLicenseNumber(?string $licenseNumber): static
    {
        $this->licenseNumber = $licenseNumber;

        return $this;
    }

    public function getLocation(): ?ClinicLocation
    {
        return $this->location;
    }

    public function setLocation(?ClinicLocation $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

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
