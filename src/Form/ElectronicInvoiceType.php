<?php

namespace App\Form;

use App\Entity\ElectronicInvoice;
use App\Entity\Patient;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ElectronicInvoiceType extends AbstractType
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
            ->add('customerName', TextType::class, [
                'label' => 'Razón social / Cliente',
                'attr' => ['placeholder' => 'Nombre completo o empresa'],
            ])
            ->add('customerDocument', TextType::class, [
                'label' => 'RUC / Cédula / Pasaporte',
                'attr' => ['placeholder' => '1712345678001'],
            ])
            ->add('subtotal', NumberType::class, [
                'label' => 'Subtotal ($)',
                'scale' => 2,
                'attr' => ['placeholder' => '100.00', 'step' => '0.01'],
            ])
            ->add('taxAmount', NumberType::class, [
                'label' => 'Impuestos / IVA ($)',
                'scale' => 2,
                'attr' => ['placeholder' => '0.00', 'step' => '0.01'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ElectronicInvoice::class,
        ]);
    }
}
