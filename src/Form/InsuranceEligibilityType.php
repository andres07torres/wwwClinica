<?php

namespace App\Form;

use App\Entity\InsuranceEligibility;
use App\Entity\InsurancePlan;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsuranceEligibilityType extends AbstractType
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
            ->add('plan', EntityType::class, [
                'class' => InsurancePlan::class,
                'label' => 'Aseguradora y plan',
                'placeholder' => 'Seleccione un plan...',
                'choice_label' => static fn (InsurancePlan $pl): string => sprintf(
                    '%s - %s (%s%%)',
                    $pl->getInsurerName(),
                    $pl->getPlanName(),
                    number_format($pl->getCoveragePercent(), 0),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('pl')
                    ->andWhere('pl.isActive = true')
                    ->orderBy('pl.insurerName', 'ASC'),
            ])
            ->add('policyNumber', TextType::class, [
                'label' => 'Número de póliza / Afiliación',
                'attr' => ['placeholder' => 'POL-984512'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado de elegibilidad',
                'choices' => [
                    'Vigente' => 'Vigente',
                    'Suspendida' => 'Suspendida',
                    'Vencida' => 'Vencida',
                ],
            ])
            ->add('validUntil', DateType::class, [
                'label' => 'Válido hasta',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            ->add('verifiedBy', TextType::class, [
                'label' => 'Verificado por',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InsuranceEligibility::class,
        ]);
    }
}
