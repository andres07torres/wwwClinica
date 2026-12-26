<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\PharmacyItem;
use App\Entity\PharmacyMovement;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotNull;

class PharmacyDispenseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'label' => 'Paciente',
                'placeholder' => 'Seleccione un paciente...',
                'choice_label' => static fn (Patient $p): string => sprintf('%s (%s)', $p->getFullName(), $p->getNhc() ?? $p->getDocumentNumber()),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('p')
                    ->andWhere('p.isActive = true')
                    ->orderBy('p.lastName', 'ASC'),
                'constraints' => [new NotNull(message: 'Seleccione el paciente.')],
            ])
            ->add('item', EntityType::class, [
                'class' => PharmacyItem::class,
                'label' => 'Medicamento / Insumo',
                'placeholder' => 'Seleccione un producto...',
                'choice_label' => static fn (PharmacyItem $i): string => sprintf('%s - %s (Stock: %d)', $i->getCode(), $i->getName(), $i->getCurrentStock()),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('i')
                    ->andWhere('i.isActive = true')
                    ->orderBy('i.name', 'ASC'),
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Cantidad a dispensar',
            ])
            ->add('reference', TextType::class, [
                'label' => 'N.° de receta / Referencia (opcional)',
                'required' => false,
                'attr' => ['placeholder' => 'RX-2026-00001'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PharmacyMovement::class,
        ]);
    }
}
