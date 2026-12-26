<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\PatientAllergy;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PatientAllergyType extends AbstractType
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
            ->add('alertType', ChoiceType::class, [
                'label' => 'Tipo',
                'choices' => [
                    'Alergia' => 'Alergia',
                    'Alerta clínica' => 'Alerta clínica',
                ],
            ])
            ->add('severity', ChoiceType::class, [
                'label' => 'Severidad',
                'choices' => [
                    'Leve' => 'Leve',
                    'Moderada' => 'Moderada',
                    'Crítica' => 'Crítica',
                ],
            ])
            ->add('allergen', TextType::class, [
                'label' => 'Alérgeno o alerta',
                'attr' => ['placeholder' => 'Penicilina / Látex / Riesgo de caída'],
            ])
            ->add('reaction', TextType::class, [
                'label' => 'Reacción / Indicación',
                'required' => false,
                'attr' => ['placeholder' => 'Urticaria generalizada / Broncoespasmo'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Alerta activa',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PatientAllergy::class,
        ]);
    }
}
