<?php

namespace App\Form;

use App\Entity\LabOrder;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LabOrderType extends AbstractType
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
            ->add('category', ChoiceType::class, [
                'label' => 'Área / Categoría',
                'choices' => [
                    'Laboratorio clínico' => 'Laboratorio clínico',
                    'Imagenología / Rayos X' => 'Imagenología / Rayos X',
                    'Ecografía' => 'Ecografía',
                    'Tomografía (TAC)' => 'Tomografía (TAC)',
                    'Resonancia (RM)' => 'Resonancia (RM)',
                ],
            ])
            ->add('examName', TextType::class, [
                'label' => 'Examen o estudio solicitado',
                'attr' => ['placeholder' => 'Biometría hemática completa / Rx tórax PA'],
            ])
            ->add('priority', ChoiceType::class, [
                'label' => 'Prioridad',
                'choices' => [
                    'Rutina' => 'Rutina',
                    'Urgente' => 'Urgente',
                    'STAT (Inmediato)' => 'STAT',
                ],
            ])
            ->add('requestedBy', TextType::class, [
                'label' => 'Médico solicitante',
                'attr' => ['placeholder' => 'Dr. Carlos Mendoza'],
            ])
            ->add('clinicalNotes', TextareaType::class, [
                'label' => 'Indicaciones clínicas / Diagnóstico presuntivo',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Sospecha diagnóstica, ayuno requerido o región anatómica'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LabOrder::class,
        ]);
    }
}
