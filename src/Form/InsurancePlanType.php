<?php

namespace App\Form;

use App\Entity\InsurancePlan;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsurancePlanType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'SEG-001'],
            ])
            ->add('insurerName', TextType::class, [
                'label' => 'Aseguradora / Convenio',
                'attr' => ['placeholder' => 'Salud S.A. / IESS / Bupa'],
            ])
            ->add('planName', TextType::class, [
                'label' => 'Nombre del plan',
                'attr' => ['placeholder' => 'Plan Corporativo Gold'],
            ])
            ->add('coveragePercent', NumberType::class, [
                'label' => 'Cobertura (%)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('copayFixed', NumberType::class, [
                'label' => 'Copago fijo ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('contactPhone', TextType::class, [
                'label' => 'Teléfono / Mesa de ayuda',
                'required' => false,
                'attr' => ['placeholder' => '1800-123456'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Convenio activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InsurancePlan::class,
        ]);
    }
}
