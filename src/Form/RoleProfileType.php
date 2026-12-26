<?php

namespace App\Form;

use App\Entity\RoleProfile;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RoleProfileType extends AbstractType
{
    public const AVAILABLE_MODULES = [
        'Admisión y Pacientes' => 'admision',
        'Agenda y Citas' => 'agenda',
        'Historia Clínica (HCE)' => 'hce',
        'Recetas (e-Rx)' => 'recetas',
        'Enfermería y Triaje' => 'enfermeria',
        'Facturación y Caja' => 'facturacion',
        'Gestión de Usuarios (RBAC)' => 'usuarios',
        'Auditoría' => 'auditoria',
        'Configuración' => 'configuracion',
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Código de rol',
                'attr' => ['placeholder' => 'ROLE_MEDICO'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Nombre del perfil',
                'attr' => ['placeholder' => 'Médico Tratante'],
            ])
            ->add('description', TextType::class, [
                'label' => 'Descripción',
                'required' => false,
                'attr' => ['placeholder' => 'Acceso clínico a agenda, HCE y emisión de recetas'],
            ])
            ->add('permissions', ChoiceType::class, [
                'label' => 'Permisos por módulo',
                'multiple' => true,
                'expanded' => true,
                'choices' => self::AVAILABLE_MODULES,
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Rol activo',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RoleProfile::class,
        ]);
    }
}
