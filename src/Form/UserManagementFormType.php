<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserManagementFormType extends AbstractType
{
    public const AVAILABLE_ROLES = [
        'Administrador' => 'ROLE_ADMIN',
        'Médico' => 'ROLE_MEDICO',
        'Enfermería' => 'ROLE_ENFERMERIA',
        'Recepción' => 'ROLE_RECEPCION',
        'Caja y Facturación' => 'ROLE_CAJA',
        'Farmacia' => 'ROLE_FARMACIA',
        'Usuario básico' => 'ROLE_USER',
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = (bool) $options['is_edit'];

        $passwordConstraints = [
            new Length(
                min: 8,
                max: 4096,
                minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.',
            ),
        ];

        if (!$isEdit) {
            array_unshift($passwordConstraints, new NotBlank(message: 'Ingrese una contraseña.'));
        }

        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nombre completo',
                'attr' => ['placeholder' => 'Dra. Ana Pérez'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
                'attr' => ['placeholder' => 'nombre@clinica.ec'],
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'Roles asignados',
                'choices' => self::AVAILABLE_ROLES,
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Cuenta activa',
                'required' => false,
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => $isEdit ? 'Nueva contraseña (opcional)' : 'Contraseña',
                'mapped' => false,
                'required' => !$isEdit,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => $passwordConstraints,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_edit' => false,
        ]);

        $resolver->setAllowedTypes('is_edit', 'bool');
    }
}
