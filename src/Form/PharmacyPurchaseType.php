<?php

namespace App\Form;

use App\Entity\PharmacyItem;
use App\Entity\PharmacyMovement;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class PharmacyPurchaseType extends AbstractType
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
            ->add('supplierName', TextType::class, [
                'label' => 'Proveedor',
                'attr' => ['placeholder' => 'Droguería Nacional S.A.'],
                'constraints' => [new NotBlank(message: 'Ingrese el nombre del proveedor.')],
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Cantidad comprada',
            ])
            ->add('unitCost', NumberType::class, [
                'label' => 'Costo unitario ($)',
                'scale' => 2,
                'required' => false,
                'attr' => ['step' => '0.01'],
            ])
            ->add('reference', TextType::class, [
                'label' => 'Factura / Guía de proveedor',
                'required' => false,
                'attr' => ['placeholder' => 'FAC-PROV-00125'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PharmacyMovement::class,
        ]);
    }
}
