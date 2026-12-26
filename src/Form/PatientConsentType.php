<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\PatientConsent;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PatientConsentType extends AbstractType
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
            ->add('consentType', ChoiceType::class, [
                'label' => 'Tipo de consentimiento',
                'choices' => [
                    'Atención médica' => 'Atención médica',
                    'Protección de datos' => 'Protección de datos',
                    'Procedimiento quirúrgico / invasivo' => 'Procedimiento',
                    'Otro' => 'Otro',
                ],
            ])
            ->add('title', TextType::class, [
                'label' => 'Título del documento',
                'attr' => ['placeholder' => 'Consentimiento informado de consulta externa'],
            ])
            ->add('signedBy', TextType::class, [
                'label' => 'Firmado por',
                'attr' => ['placeholder' => 'Nombre del paciente o representante'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Vigente' => 'Vigente',
                    'Revocado' => 'Revocado',
                ],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Observaciones',
                'required' => false,
                'attr' => ['rows' => 3],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PatientConsent::class,
        ]);
    }
}
