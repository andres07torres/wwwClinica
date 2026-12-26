<?php

namespace App\Form;

use App\Entity\ClinicalCatalogItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalCatalogItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('catalogType', ChoiceType::class, [
                'label' => 'Tipo de catálogo',
                'choices' => [
                    'CIE-10 (Diagnósticos)' => 'CIE-10',
                    'Alergias' => 'Alergias',
                    'Medicamentos' => 'Medicamentos',
                    'Exámenes' => 'Exámenes',
                    'Procedimientos' => 'Procedimientos',
                ],
            ])
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'J00 / ALG-01'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Nombre / Descripción corta',
                'attr' => ['placeholder' => 'Rinofaringitis aguda (resfriado común)'],
            ])
            ->add('description', TextType::class, [
                'label' => 'Detalle adicional (opcional)',
                'required' => false,
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Ítem activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalCatalogItem::class,
        ]);
    }
}
