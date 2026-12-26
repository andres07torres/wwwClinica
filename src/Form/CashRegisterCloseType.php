<?php

namespace App\Form;

use App\Entity\CashRegisterClose;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CashRegisterCloseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('shift', ChoiceType::class, [
                'label' => 'Turno / Corte',
                'choices' => [
                    'Mañana' => 'Mañana',
                    'Tarde' => 'Tarde',
                    'Noche' => 'Noche',
                    'Diario' => 'Diario',
                ],
            ])
            ->add('openingAmount', NumberType::class, [
                'label' => 'Fondo inicial ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('cashTotal', NumberType::class, [
                'label' => 'Recaudado efectivo ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('cardTotal', NumberType::class, [
                'label' => 'Recaudado tarjetas ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('transferTotal', NumberType::class, [
                'label' => 'Recaudado transferencias ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('declaredAmount', NumberType::class, [
                'label' => 'Total arqueado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('closedBy', TextType::class, [
                'label' => 'Responsable del cierre',
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Observaciones de arqueo',
                'required' => false,
                'attr' => ['rows' => 2],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CashRegisterClose::class,
        ]);
    }
}
