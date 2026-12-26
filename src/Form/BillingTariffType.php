<?php

namespace App\Form;

use App\Entity\BillingTariff;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BillingTariffType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'TAR-001'],
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Categoría',
                'choices' => [
                    'Consulta' => 'Consulta',
                    'Laboratorio' => 'Laboratorio',
                    'Imagenología' => 'Imagenología',
                    'Procedimiento' => 'Procedimiento',
                    'Farmacia' => 'Farmacia',
                    'Hospitalización' => 'Hospitalización',
                ],
            ])
            ->add('name', TextType::class, [
                'label' => 'Descripción del servicio',
                'attr' => ['placeholder' => 'Consulta de medicina general'],
            ])
            ->add('basePrice', NumberType::class, [
                'label' => 'Precio base ($)',
                'scale' => 2,
                'attr' => ['placeholder' => '35.00', 'step' => '0.01'],
            ])
            ->add('taxRate', NumberType::class, [
                'label' => 'IVA (%)',
                'scale' => 2,
                'attr' => ['placeholder' => '0.00', 'step' => '0.01'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Tarifario activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BillingTariff::class,
        ]);
    }
}
