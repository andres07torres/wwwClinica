<?php

namespace App\Form;

use App\Entity\LabOrder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class LabResultType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('resultValue', TextType::class, [
                'label' => 'Resultado principal / Valor',
                'attr' => ['placeholder' => 'Ej: 18.4 g/dL, Positivo, Sin hallazgos patológicos'],
                'constraints' => [new NotBlank(message: 'Ingrese el valor o hallazgo principal.')],
            ])
            ->add('referenceRange', TextType::class, [
                'label' => 'Rango de referencia',
                'required' => false,
                'attr' => ['placeholder' => 'Ej: 12.0 - 16.0 g/dL'],
            ])
            ->add('resultSummary', TextareaType::class, [
                'label' => 'Informe e interpretación clínica',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Observaciones del analista o médico radiólogo'],
            ])
            ->add('isCritical', CheckboxType::class, [
                'label' => 'Marcar como resultado crítico (genera alerta prioritaria)',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LabOrder::class,
        ]);
    }
}
