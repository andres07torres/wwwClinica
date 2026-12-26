<?php

namespace App\Form;

use App\Entity\BillingPayment;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BillingPaymentType extends AbstractType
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
            ->add('concept', TextType::class, [
                'label' => 'Concepto',
                'attr' => ['placeholder' => 'Consulta externa + copago'],
            ])
            ->add('totalAmount', NumberType::class, [
                'label' => 'Monto cobrado ($)',
                'scale' => 2,
                'attr' => ['placeholder' => '45.00', 'step' => '0.01'],
            ])
            ->add('copayAmount', NumberType::class, [
                'label' => 'Copago ($)',
                'scale' => 2,
                'attr' => ['placeholder' => '10.00', 'step' => '0.01'],
            ])
            ->add('paymentMethod', ChoiceType::class, [
                'label' => 'Medio de pago',
                'choices' => [
                    'Efectivo' => 'Efectivo',
                    'Tarjeta débito/crédito' => 'Tarjeta débito/crédito',
                    'Transferencia bancaria' => 'Transferencia bancaria',
                    'Cheque' => 'Cheque',
                    'Billetera digital' => 'Billetera digital',
                ],
            ])
            ->add('cashierName', TextType::class, [
                'label' => 'Cajero responsable',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BillingPayment::class,
        ]);
    }
}
