<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\VitalSign;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VitalSignType extends AbstractType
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
            ->add('triageLevel', ChoiceType::class, [
                'label' => 'Nivel de triaje (Manchester)',
                'choices' => [
                    'Nivel I - Resucitación (Rojo)' => 'Nivel I - Resucitación',
                    'Nivel II - Emergencia (Naranja)' => 'Nivel II - Emergencia',
                    'Nivel III - Urgencia (Amarillo)' => 'Nivel III - Urgencia',
                    'Nivel IV - Menos urgente (Verde)' => 'Nivel IV - Menos urgente',
                    'Nivel V - No urgente (Azul)' => 'Nivel V - No urgente',
                ],
            ])
            ->add('temperature', NumberType::class, [
                'label' => 'Temperatura (°C)',
                'scale' => 1,
                'attr' => ['placeholder' => '36.5', 'step' => '0.1'],
            ])
            ->add('systolicBp', IntegerType::class, [
                'label' => 'PA Sistólica (mmHg)',
                'attr' => ['placeholder' => '120'],
            ])
            ->add('diastolicBp', IntegerType::class, [
                'label' => 'PA Diastólica (mmHg)',
                'attr' => ['placeholder' => '80'],
            ])
            ->add('heartRate', IntegerType::class, [
                'label' => 'FC (lpm)',
                'attr' => ['placeholder' => '76'],
            ])
            ->add('respiratoryRate', IntegerType::class, [
                'label' => 'FR (rpm)',
                'attr' => ['placeholder' => '18'],
            ])
            ->add('spo2', IntegerType::class, [
                'label' => 'SpO2 (%)',
                'attr' => ['placeholder' => '98'],
            ])
            ->add('recordedBy', TextType::class, [
                'label' => 'Registrado por',
                'attr' => ['placeholder' => 'Lic. Ana Gómez'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VitalSign::class,
        ]);
    }
}
