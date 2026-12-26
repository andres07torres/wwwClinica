<?php

namespace App\Form;

use App\Entity\PharmacyItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PharmacyItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'MED-001'],
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Categoría',
                'choices' => [
                    'Medicamento' => 'Medicamento',
                    'Insumo médico' => 'Insumo médico',
                    'Material quirúrgico' => 'Material quirúrgico',
                    'Solución IV' => 'Solución IV',
                ],
            ])
            ->add('name', TextType::class, [
                'label' => 'Nombre genérico / comercial',
                'attr' => ['placeholder' => 'Amoxicilina 500 mg'],
            ])
            ->add('presentation', TextType::class, [
                'label' => 'Presentación',
                'attr' => ['placeholder' => 'Caja x 20 cápsulas'],
            ])
            ->add('unitPrice', NumberType::class, [
                'label' => 'Precio unitario ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('minStock', IntegerType::class, [
                'label' => 'Stock mínimo de alerta',
            ])
            ->add('currentStock', IntegerType::class, [
                'label' => 'Stock inicial',
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Producto activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PharmacyItem::class,
        ]);
    }
}
