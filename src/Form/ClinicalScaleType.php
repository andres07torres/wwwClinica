<?php

namespace App\Form;

use App\Entity\ClinicalScale;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalScaleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'label' => 'Paciente',
                'placeholder' => 'Seleccione un paciente...',
                'choice_label' => static fn (Patient $p): string => sprintf(
                    '%s (%s)',
                    $p->getFullName(),
                    $p->getNhc() ?? $p->getDocumentNumber(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('p')
                    ->andWhere('p.isActive = true')
                    ->orderBy('p.lastName', 'ASC'),
            ])
            ->add('scaleName', ChoiceType::class, [
                'label' => 'Escala clínica',
                'choices' => [
                    'Escala de Coma de Glasgow' => 'Escala de Coma de Glasgow',
                    'Escala Visual Análoga (EVA Dolor)' => 'Escala Visual Análoga (EVA Dolor)',
                    'Escala de Braden (Úlceras por presión)' => 'Escala de Braden (Úlceras por presión)',
                    'Escala de Morse (Riesgo de caídas)' => 'Escala de Morse (Riesgo de caídas)',
                    'Escala NEWS2 (Alerta temprana)' => 'Escala NEWS2 (Alerta temprana)',
                ],
            ])
            ->add('score', IntegerType::class, [
                'label' => 'Puntaje',
                'attr' => ['placeholder' => '15'],
            ])
            ->add('interpretation', TextType::class, [
                'label' => 'Interpretación / Riesgo',
                'attr' => ['placeholder' => 'Riesgo bajo / Sin deterioro neurológico'],
            ])
            ->add('observations', TextareaType::class, [
                'label' => 'Observaciones',
                'required' => false,
                'attr' => ['rows' => 3],
            ])
            ->add('recordedBy', TextType::class, [
                'label' => 'Evaluado por',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalScale::class,
        ]);
    }
}
