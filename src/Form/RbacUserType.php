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

class RbacUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = (bool) $options['is_edit'];

        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nombre completo',
                'attr' => ['placeholder' => 'Dra. María López'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo institucional',
                'attr' => ['placeholder' => 'maria.lopez@clinica.ec'],
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'Roles asignados',
                'multiple' => true,
                'expanded' => true,
                'choices' => [
                    'Administrador (ROLE_ADMIN)' => 'ROLE_ADMIN',
                    'Médico (ROLE_MEDICO)' => 'ROLE_MEDICO',
                    'Enfermería (ROLE_ENFERMERIA)' => 'ROLE_ENFERMERIA',
                    'Recepción / Admisión (ROLE_RECEPCION)' => 'ROLE_RECEPCION',
                    'Caja / Facturación (ROLE_CAJA)' => 'ROLE_CAJA',
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => $isEdit ? 'Nueva contraseña (opcional)' : 'Contraseña inicial',
                'mapped' => false,
                'required' => !$isEdit,
                'constraints' => [
                    new Length(min: 8, minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.'),
                ],
                'attr' => ['autocomplete' => 'new-password'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Usuario activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_edit' => false,
        ]);
    }
}
