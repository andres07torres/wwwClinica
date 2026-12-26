<?php

namespace App\Form;

use App\Entity\Appointment;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'label' => 'Paciente',
                'placeholder' => 'Seleccione un paciente...',
                'choice_label' => static fn (Patient $p): string => sprintf(
                    '%s (%s)',
                    $p->getFullName(),
                    $p->getNhc() ?? $p->getDocumentNumber(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('p')
                    ->andWhere('p.isActive = true')
                    ->orderBy('p.lastName', 'ASC'),
            ])
            ->add('doctorName', TextType::class, [
                'label' => 'Médico',
                'attr' => ['placeholder' => 'Dr. Carlos Mendoza'],
            ])
            ->add('specialty', ChoiceType::class, [
                'label' => 'Especialidad',
                'placeholder' => 'Seleccione una especialidad...',
                'choices' => SpecialtyChoices::CHOICES,
            ])
            ->add('room', TextType::class, [
                'label' => 'Consultorio',
                'required' => false,
                'attr' => ['placeholder' => 'Consultorio 1'],
            ])
            ->add('scheduledAt', DateTimeType::class, [
                'label' => 'Fecha y hora',
                'widget' => 'single_text',
            ])
            ->add('durationMinutes', IntegerType::class, [
                'label' => 'Duración (min)',
                'attr' => ['min' => 10, 'max' => 180],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Programada' => 'Programada',
                    'Confirmada' => 'Confirmada',
                    'En sala' => 'En sala',
                    'Atendida' => 'Atendida',
                    'Cancelada' => 'Cancelada',
                ],
            ])
            ->add('reason', TextType::class, [
                'label' => 'Motivo de consulta',
                'required' => false,
                'attr' => ['placeholder' => 'Control general'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
        ]);
    }
}
