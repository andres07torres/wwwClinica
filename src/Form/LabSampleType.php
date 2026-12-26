<?php

namespace App\Form;

use App\Entity\LabOrder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class LabSampleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sampleType', ChoiceType::class, [
                'label' => 'Tipo de muestra',
                'choices' => [
                    'Sangre venosa (Tubo EDTA)' => 'Sangre venosa (Tubo EDTA)',
                    'Suero (Tubo rojo / gel)' => 'Suero (Tubo rojo / gel)',
                    'Orina espontánea' => 'Orina espontánea',
                    'Heces / Coprológico' => 'Heces / Coprológico',
                    'Hisopado nasofaríngeo / Cultivo' => 'Hisopado nasofaríngeo / Cultivo',
                    'Imagenología (Sin muestra física)' => 'Imagenología (Sin muestra física)',
                ],
                'constraints' => [new NotBlank(message: 'Seleccione el tipo de muestra.')],
            ])
            ->add('sampleCode', TextType::class, [
                'label' => 'Código de muestra / Etiqueta',
                'attr' => ['placeholder' => 'MUE-2026-00001'],
                'constraints' => [new NotBlank(message: 'Ingrese el código de muestra.')],
            ])
            ->add('sampleCollectedBy', TextType::class, [
                'label' => 'Responsable de toma',
                'attr' => ['placeholder' => 'Lic. María Torres'],
                'constraints' => [new NotBlank(message: 'Ingrese el responsable de la toma.')],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LabOrder::class,
        ]);
    }
}
