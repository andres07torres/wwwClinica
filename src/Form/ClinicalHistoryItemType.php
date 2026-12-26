<?php

namespace App\Form;

use App\Entity\ClinicalHistoryItem;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClinicalHistoryItemType extends AbstractType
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
            ->add('category', ChoiceType::class, [
                'label' => 'Categoría',
                'choices' => [
                    'Patológicos' => 'Patológicos',
                    'Quirúrgicos' => 'Quirúrgicos',
                    'Familiares' => 'Familiares',
                    'Gineco-obstétricos' => 'Gineco-obstétricos',
                    'Hábitos' => 'Hábitos',
                ],
            ])
            ->add('title', TextType::class, [
                'label' => 'Antecedente / Condición',
                'attr' => ['placeholder' => 'Hipertensión arterial diagnosticada en 2020'],
            ])
            ->add('details', TextareaType::class, [
                'label' => 'Detalles clínicos',
                'required' => false,
                'attr' => ['rows' => 3],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClinicalHistoryItem::class,
        ]);
    }
}
