<?php

namespace App\Form;

use App\Entity\PharmacyBatch;
use App\Entity\PharmacyItem;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PharmacyBatchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('item', EntityType::class, [
                'class' => PharmacyItem::class,
                'label' => 'Medicamento / Insumo',
                'placeholder' => 'Seleccione un producto...',
                'choice_label' => static fn (PharmacyItem $i): string => sprintf('%s - %s (%s)', $i->getCode(), $i->getName(), $i->getPresentation()),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('i')
                    ->andWhere('i.isActive = true')
                    ->orderBy('i.name', 'ASC'),
            ])
            ->add('batchNumber', TextType::class, [
                'label' => 'Número de lote',
                'attr' => ['placeholder' => 'LOT-2026-A1'],
            ])
            ->add('expiryDate', DateType::class, [
                'label' => 'Fecha de vencimiento',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Cantidad ingresada',
            ])
            ->add('supplier', TextType::class, [
                'label' => 'Proveedor (opcional)',
                'required' => false,
                'attr' => ['placeholder' => 'Distribuidora Médica S.A.'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PharmacyBatch::class,
        ]);
    }
}
