<?php

namespace App\Form;

use App\Entity\InsuranceGlosa;
use App\Entity\InsuranceSettlement;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsuranceGlosaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('settlement', EntityType::class, [
                'class' => InsuranceSettlement::class,
                'label' => 'Liquidación asociada',
                'placeholder' => 'Seleccione una liquidación...',
                'choice_label' => static fn (InsuranceSettlement $s): string => sprintf(
                    '%s - %s (%s)',
                    $s->getSettlementCode(),
                    $s->getPlan()?->getInsurerName() ?? '',
                    $s->getPeriodLabel(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('s')
                    ->orderBy('s.id', 'DESC'),
            ])
            ->add('reason', TextType::class, [
                'label' => 'Motivo de glosa u objeción',
                'attr' => ['placeholder' => 'Falta soporte de autorización previa / Tarifa excedida'],
            ])
            ->add('objectedAmount', NumberType::class, [
                'label' => 'Monto objetado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('acceptedAmount', NumberType::class, [
                'label' => 'Monto aceptado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Pendiente' => 'Pendiente',
                    'Respondida' => 'Respondida',
                    'Conciliada' => 'Conciliada',
                ],
            ])
            ->add('dueDate', DateType::class, [
                'label' => 'Fecha límite de respuesta',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            ->add('createdBy', TextType::class, [
                'label' => 'Responsable',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InsuranceGlosa::class,
        ]);
    }
}
