<?php

namespace App\Form;

use App\Entity\ClinicalDiagnosis;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalDiagnosisType extends AbstractType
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
            ->add('codeSystem', ChoiceType::class, [
                'label' => 'Sistema',
                'choices' => [
                    'CIE-10' => 'CIE-10',
                    'CIE-11' => 'CIE-11',
                ],
            ])
            ->add('code', TextType::class, [
                'label' => 'Código',
                'attr' => ['placeholder' => 'J06.9'],
            ])
            ->add('description', TextType::class, [
                'label' => 'Descripción clínica',
                'attr' => ['placeholder' => 'Infección aguda de las vías respiratorias superiores'],
            ])
            ->add('diagnosisType', ChoiceType::class, [
                'label' => 'Tipo',
                'choices' => [
                    'Definitivo' => 'Definitivo',
                    'Presuntivo' => 'Presuntivo',
                ],
            ])
            ->add('isPrimary', CheckboxType::class, [
                'label' => 'Diagnóstico principal',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalDiagnosis::class,
        ]);
    }
}
