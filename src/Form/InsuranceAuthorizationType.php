<?php

namespace App\Form;

use App\Entity\InsuranceAuthorization;
use App\Entity\InsurancePlan;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsuranceAuthorizationType extends AbstractType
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
            ->add('plan', EntityType::class, [
                'class' => InsurancePlan::class,
                'label' => 'Aseguradora y plan',
                'placeholder' => 'Seleccione un plan...',
                'choice_label' => static fn (InsurancePlan $pl): string => sprintf(
                    '%s - %s',
                    $pl->getInsurerName(),
                    $pl->getPlanName(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('pl')
                    ->andWhere('pl.isActive = true')
                    ->orderBy('pl.insurerName', 'ASC'),
            ])
            ->add('procedureName', TextType::class, [
                'label' => 'Procedimiento / Estudio',
                'attr' => ['placeholder' => 'Resonancia magnética cerebral / Cirugía ambulatoria'],
            ])
            ->add('requestedAmount', NumberType::class, [
                'label' => 'Monto solicitado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('approvedAmount', NumberType::class, [
                'label' => 'Monto aprobado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Solicitada' => 'Solicitada',
                    'Aprobada' => 'Aprobada',
                    'Observada' => 'Observada',
                    'Negada' => 'Negada',
                ],
            ])
            ->add('requestedBy', TextType::class, [
                'label' => 'Solicitado por',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InsuranceAuthorization::class,
        ]);
    }
}
