<?php

namespace App\Form;

use App\Entity\PaymentMethodConfig;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentMethodConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre del medio de pago',
                'attr' => ['placeholder' => 'Tarjeta Visa / Mastercard'],
            ])
            ->add('methodType', ChoiceType::class, [
                'label' => 'Tipo',
                'choices' => [
                    'Efectivo' => 'Efectivo',
                    'Tarjeta' => 'Tarjeta',
                    'Transferencia' => 'Transferencia',
                    'Billetera digital' => 'Billetera digital',
                    'Convenio' => 'Convenio',
                ],
            ])
            ->add('commissionPercent', NumberType::class, [
                'label' => 'Comisión (%)',
                'scale' => 2,
                'attr' => ['placeholder' => '0.00', 'step' => '0.01'],
            ])
            ->add('accountReference', TextType::class, [
                'label' => 'Cuenta / Terminal POS (opcional)',
                'required' => false,
                'attr' => ['placeholder' => 'POS Caja 1 / Cuenta Corriente'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Medio habilitado',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PaymentMethodConfig::class,
        ]);
    }
}
