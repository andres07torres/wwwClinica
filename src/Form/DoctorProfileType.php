<?php

namespace App\Form;

use App\Entity\ClinicLocation;
use App\Entity\DoctorProfile;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DoctorProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nombre completo del médico',
                'attr' => ['placeholder' => 'Dr. Carlos Mendoza'],
            ])
            ->add('specialty', ChoiceType::class, [
                'label' => 'Especialidad',
                'choices' => [
                    'Medicina General' => 'Medicina General',
                    'Medicina Interna' => 'Medicina Interna',
                    'Pediatría' => 'Pediatría',
                    'Ginecología y Obstetricia' => 'Ginecología y Obstetricia',
                    'Cardiología' => 'Cardiología',
                    'Dermatología' => 'Dermatología',
                    'Traumatología y Ortopedia' => 'Traumatología y Ortopedia',
                    'Oftalmología' => 'Oftalmología',
                    'Odontología' => 'Odontología',
                    'Psicología Clínica' => 'Psicología Clínica',
                ],
            ])
            ->add('licenseNumber', TextType::class, [
                'label' => 'Registro / Matrícula profesional',
                'attr' => ['placeholder' => 'MSP-10482'],
            ])
            ->add('location', EntityType::class, [
                'class' => ClinicLocation::class,
                'label' => 'Sede / Consultorio asignado',
                'placeholder' => 'Sin consultorio fijo',
                'required' => false,
                'choice_label' => static fn (ClinicLocation $l): string => sprintf('%s - %s', $l->getName(), $l->getOfficeName()),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('l')
                    ->andWhere('l.isActive = true')
                    ->orderBy('l.name', 'ASC'),
            ])
            ->add('phone', TextType::class, [
                'label' => 'Teléfono',
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo institucional',
                'required' => false,
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Médico activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DoctorProfile::class,
        ]);
    }
}
