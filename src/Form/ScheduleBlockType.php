<?php

namespace App\Form;

use App\Entity\ScheduleBlock;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ScheduleBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('doctorName', TextType::class, [
                'label' => 'Profesional / Consultorio',
                'attr' => ['placeholder' => 'Dra. Ana Pérez - Consultorio 2'],
            ])
            ->add('specialty', ChoiceType::class, [
                'label' => 'Especialidad',
                'placeholder' => 'Seleccione una especialidad...',
                'choices' => SpecialtyChoices::CHOICES,
            ])
            ->add('blockType', ChoiceType::class, [
                'label' => 'Tipo',
                'choices' => [
                    'Horario regular' => 'Horario regular',
                    'Bloqueo' => 'Bloqueo',
                    'Turno extra' => 'Turno extra',
                ],
            ])
            ->add('blockDate', DateType::class, [
                'label' => 'Fecha',
                'widget' => 'single_text',
            ])
            ->add('startTime', TextType::class, [
                'label' => 'Hora inicio',
                'attr' => ['type' => 'time'],
            ])
            ->add('endTime', TextType::class, [
                'label' => 'Hora fin',
                'attr' => ['type' => 'time'],
            ])
            ->add('reason', TextType::class, [
                'label' => 'Motivo / Observación',
                'required' => false,
                'attr' => ['placeholder' => 'Ej. Congreso médico o jornada normal'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ScheduleBlock::class,
        ]);
    }
}
