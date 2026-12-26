<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\Prescription;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PrescriptionType extends AbstractType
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
            ->add('doctorName', TextType::class, [
                'label' => 'Médico prescriptor',
                'attr' => ['placeholder' => 'Dra. Ana Pérez'],
            ])
            ->add('medication', TextType::class, [
                'label' => 'Medicamento / Concentración',
                'attr' => ['placeholder' => 'Amoxicilina 500 mg cápsulas'],
            ])
            ->add('dosage', TextType::class, [
                'label' => 'Dosis',
                'attr' => ['placeholder' => '1 cápsula'],
            ])
            ->add('frequency', TextType::class, [
                'label' => 'Frecuencia',
                'attr' => ['placeholder' => 'Cada 8 horas'],
            ])
            ->add('durationDays', IntegerType::class, [
                'label' => 'Duración (días)',
                'attr' => ['min' => 1, 'max' => 365],
            ])
            ->add('instructions', TextareaType::class, [
                'label' => 'Indicaciones adicionales',
                'required' => false,
                'attr' => ['rows' => 2, 'placeholder' => 'Tomar después de las comidas'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Prescription::class,
        ]);
    }
}
