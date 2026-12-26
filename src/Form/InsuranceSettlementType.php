<?php

namespace App\Form;

use App\Entity\InsurancePlan;
use App\Entity\InsuranceSettlement;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsuranceSettlementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('plan', EntityType::class, [
                'class' => InsurancePlan::class,
                'label' => 'Aseguradora y plan',
                'placeholder' => 'Seleccione un plan...',
                'choice_label' => static fn (InsurancePlan $pl): string => sprintf(
                    '%s - %s',
                    $pl->getInsurerName(),
                    $pl->getPlanName(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('pl')
                    ->orderBy('pl.insurerName', 'ASC'),
            ])
            ->add('periodLabel', TextType::class, [
                'label' => 'Periodo / Lote',
                'attr' => ['placeholder' => 'Diciembre 2026 - Lote 01'],
            ])
            ->add('claimCount', IntegerType::class, [
                'label' => 'N.° de atenciones',
            ])
            ->add('billedAmount', NumberType::class, [
                'label' => 'Monto facturado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('approvedAmount', NumberType::class, [
                'label' => 'Monto aprobado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Enviada' => 'Enviada',
                    'En revisión' => 'En revisión',
                    'Pagada' => 'Pagada',
                ],
            ])
            ->add('createdBy', TextType::class, [
                'label' => 'Responsable',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InsuranceSettlement::class,
        ]);
    }
}
