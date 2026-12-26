<?php

namespace App\Form;

use App\Entity\NursingEvolution;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NursingEvolutionType extends AbstractType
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
            ->add('shift', ChoiceType::class, [
                'label' => 'Turno',
                'choices' => [
                    'Mañana' => 'Mañana',
                    'Tarde' => 'Tarde',
                    'Noche' => 'Noche',
                ],
            ])
            ->add('patientCondition', ChoiceType::class, [
                'label' => 'Estado general',
                'choices' => [
                    'Estable' => 'Estable',
                    'En observación' => 'En observación',
                    'Mejoría clínica' => 'Mejoría clínica',
                    'Delicado' => 'Delicado',
                    'Crítico' => 'Crítico',
                ],
            ])
            ->add('interventions', TextareaType::class, [
                'label' => 'Intervenciones y cuidados realizados',
                'attr' => ['rows' => 3, 'placeholder' => 'Control de vía periférica, curación de herida, movilización...'],
            ])
            ->add('observations', TextareaType::class, [
                'label' => 'Observaciones de entrega de turno',
                'required' => false,
                'attr' => ['rows' => 2],
            ])
            ->add('recordedBy', TextType::class, [
                'label' => 'Enfermero/a responsable',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NursingEvolution::class,
        ]);
    }
}
