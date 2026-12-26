<?php

namespace App\Form;

use App\Entity\MedicationAdministration;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MedicationAdministrationType extends AbstractType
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
            ->add('medicationName', TextType::class, [
                'label' => 'Medicamento',
                'attr' => ['placeholder' => 'Paracetamol 1 g'],
            ])
            ->add('dose', TextType::class, [
                'label' => 'Dosis',
                'attr' => ['placeholder' => '1 frasco / 100 mL'],
            ])
            ->add('route', ChoiceType::class, [
                'label' => 'Vía de administración',
                'choices' => [
                    'Oral' => 'Oral',
                    'Intravenosa (IV)' => 'Intravenosa (IV)',
                    'Intramuscular (IM)' => 'Intramuscular (IM)',
                    'Subcutánea (SC)' => 'Subcutánea (SC)',
                    'Tópica' => 'Tópica',
                    'Inhalatoria' => 'Inhalatoria',
                ],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Administrada' => 'Administrada',
                    'Pendiente' => 'Pendiente',
                    'Omitida' => 'Omitida',
                ],
            ])
            ->add('administeredBy', TextType::class, [
                'label' => 'Administrado por',
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Observaciones (reacciones o motivo de omisión)',
                'required' => false,
                'attr' => ['rows' => 2],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MedicationAdministration::class,
        ]);
    }
}
