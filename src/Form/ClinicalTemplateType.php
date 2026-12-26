<?php

namespace App\Form;

use App\Entity\ClinicalTemplate;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre de la plantilla',
                'attr' => ['placeholder' => 'Control prenatal estándar'],
            ])
            ->add('specialty', ChoiceType::class, [
                'label' => 'Especialidad',
                'placeholder' => 'Seleccione una especialidad...',
                'choices' => SpecialtyChoices::CHOICES,
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Tipo de plantilla',
                'choices' => [
                    'SOAP' => 'SOAP',
                    'Anamnesis' => 'Anamnesis',
                    'Indicaciones' => 'Indicaciones',
                ],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenido',
                'attr' => ['rows' => 4],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Plantilla activa',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalTemplate::class,
        ]);
    }
}
