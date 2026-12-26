<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\WaitlistEntry;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WaitlistEntryType extends AbstractType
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
            ->add('specialty', ChoiceType::class, [
                'label' => 'Especialidad',
                'placeholder' => 'Seleccione una especialidad...',
                'choices' => SpecialtyChoices::CHOICES,
            ])
            ->add('preferredDoctor', TextType::class, [
                'label' => 'Médico preferido',
                'required' => false,
                'attr' => ['placeholder' => 'Opcional'],
            ])
            ->add('priority', ChoiceType::class, [
                'label' => 'Prioridad',
                'choices' => [
                    'Normal' => 'Normal',
                    'Preferente' => 'Preferente',
                    'Urgente' => 'Urgente',
                ],
            ])
            ->add('preferredDate', DateType::class, [
                'label' => 'Fecha deseada',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('notes', TextType::class, [
                'label' => 'Observaciones',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WaitlistEntry::class,
        ]);
    }
}
