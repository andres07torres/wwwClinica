<?php

namespace App\Form;

use App\Entity\CreditNote;
use App\Entity\ElectronicInvoice;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CreditNoteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('invoice', EntityType::class, [
                'class' => ElectronicInvoice::class,
                'label' => 'Factura electrónica',
                'placeholder' => 'Seleccione una factura...',
                'choice_label' => static fn (ElectronicInvoice $i): string => sprintf(
                    '%s - %s ($%0.2f)',
                    $i->getInvoiceNumber(),
                    $i->getCustomerName(),
                    $i->getTotal(),
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('i')
                    ->orderBy('i.id', 'DESC'),
            ])
            ->add('reason', TextType::class, [
                'label' => 'Motivo de emisión',
                'attr' => ['placeholder' => 'Anulación parcial / Devolución de servicio'],
            ])
            ->add('amount', NumberType::class, [
                'label' => 'Monto acreditado ($)',
                'scale' => 2,
                'attr' => ['step' => '0.01'],
            ])
            ->add('issuedBy', TextType::class, [
                'label' => 'Emitido por',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreditNote::class,
        ]);
    }
}
