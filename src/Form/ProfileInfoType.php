<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProfileInfoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nombre completo',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo institucional',
            ])
            ->add('phone', TextType::class, [
                'label' => 'Teléfono / Extensión',
                'required' => false,
                'attr' => ['placeholder' => '099-123-4567'],
            ])
            ->add('jobTitle', TextType::class, [
                'label' => 'Cargo / Área',
                'required' => false,
                'attr' => ['placeholder' => 'Médico General / Administración'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
