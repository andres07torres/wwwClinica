<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\PatientInsurance;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PatientInsuranceType extends AbstractType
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
            ->add('insurerName', TextType::class, [
                'label' => 'Aseguradora / Convenio',
                'attr' => ['placeholder' => 'Ej. SaludSA, Humana, IESS'],
            ])
            ->add('planName', TextType::class, [
                'label' => 'Plan o cobertura',
                'attr' => ['placeholder' => 'Plan Integral'],
            ])
            ->add('policyNumber', TextType::class, [
                'label' => 'Número de póliza / afiliación',
                'attr' => ['placeholder' => 'POL-000123'],
            ])
            ->add('coveragePercent', IntegerType::class, [
                'label' => 'Cobertura (%)',
                'attr' => ['min' => 0, 'max' => 100],
            ])
            ->add('validUntil', DateType::class, [
                'label' => 'Vigente hasta',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('isPrimary', CheckboxType::class, [
                'label' => 'Seguro principal',
                'required' => false,
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Convenio activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PatientInsurance::class,
        ]);
    }
}
