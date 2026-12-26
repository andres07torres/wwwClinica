<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\SoapNote;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SoapNoteType extends AbstractType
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
                'label' => 'Médico',
                'attr' => ['placeholder' => 'Dr. Carlos Mendoza'],
            ])
            ->add('subjective', TextareaType::class, [
                'label' => 'S - Subjetivo',
                'attr' => ['rows' => 2],
            ])
            ->add('objective', TextareaType::class, [
                'label' => 'O - Objetivo',
                'attr' => ['rows' => 2],
            ])
            ->add('assessment', TextareaType::class, [
                'label' => 'A - Análisis / Evaluación',
                'attr' => ['rows' => 2],
            ])
            ->add('plan', TextareaType::class, [
                'label' => 'P - Plan terapéutico',
                'attr' => ['rows' => 2],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SoapNote::class,
        ]);
    }
}
