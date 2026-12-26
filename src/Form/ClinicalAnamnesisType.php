<?php

namespace App\Form;

use App\Entity\ClinicalAnamnesis;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalAnamnesisType extends AbstractType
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
                'label' => 'Médico tratante',
                'attr' => ['placeholder' => 'Dra. Ana Pérez'],
            ])
            ->add('chiefComplaint', TextType::class, [
                'label' => 'Motivo de consulta',
                'attr' => ['placeholder' => 'Cefalea y malestar general de 48 horas'],
            ])
            ->add('currentIllness', TextareaType::class, [
                'label' => 'Enfermedad actual',
                'attr' => ['rows' => 3],
            ])
            ->add('systemsReview', TextareaType::class, [
                'label' => 'Revisión de aparatos y sistemas',
                'required' => false,
                'attr' => ['rows' => 2],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalAnamnesis::class,
        ]);
    }
}
