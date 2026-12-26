<?php

namespace App\Form;

use App\Entity\FluidBalance;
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

class FluidBalanceType extends AbstractType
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
            ->add('shift', ChoiceType::class, [
                'label' => 'Turno / Corte',
                'choices' => [
                    'Mañana' => 'Mañana',
                    'Tarde' => 'Tarde',
                    'Noche' => 'Noche',
                    '24 horas' => '24 horas',
                ],
            ])
            ->add('intakeOralMl', IntegerType::class, [
                'label' => 'Ingresos vía oral (mL)',
            ])
            ->add('intakeIvMl', IntegerType::class, [
                'label' => 'Ingresos parenterales / IV (mL)',
            ])
            ->add('outputUrineMl', IntegerType::class, [
                'label' => 'Egresos diuresis (mL)',
            ])
            ->add('outputOtherMl', IntegerType::class, [
                'label' => 'Otros egresos / drenajes (mL)',
            ])
            ->add('recordedBy', TextType::class, [
                'label' => 'Registrado por',
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Observaciones',
                'required' => false,
                'attr' => ['rows' => 2],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FluidBalance::class,
        ]);
    }
}
