<?php

namespace App\Form;

use App\Entity\ClinicLocation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicLocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'SEDE-01'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Sede',
                'attr' => ['placeholder' => 'Sede Principal'],
            ])
            ->add('officeName', TextType::class, [
                'label' => 'Consultorio / Área',
                'attr' => ['placeholder' => 'Consultorio 101 - Planta Baja'],
            ])
            ->add('address', TextType::class, [
                'label' => 'Dirección',
                'required' => false,
                'attr' => ['placeholder' => 'Av. Principal 123'],
            ])
            ->add('phone', TextType::class, [
                'label' => 'Teléfono',
                'required' => false,
                'attr' => ['placeholder' => '02-255-1234'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Sede / consultorio activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicLocation::class,
        ]);
    }
}
