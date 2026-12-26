<?php

namespace App\Form;

use App\Entity\Patient;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PatientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('documentType', ChoiceType::class, [
                'label' => 'Tipo de documento',
                'choices' => [
                    'Cédula' => 'Cédula',
                    'Pasaporte' => 'Pasaporte',
                    'RUC' => 'RUC',
                    'Otro' => 'Otro',
                ],
            ])
            ->add('documentNumber', TextType::class, [
                'label' => 'Número de documento',
                'attr' => ['placeholder' => '0912345678'],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Nombres',
                'attr' => ['placeholder' => 'María Elena'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Apellidos',
                'attr' => ['placeholder' => 'Gómez Paredes'],
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Fecha de nacimiento',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Sexo',
                'choices' => [
                    'Femenino' => 'Femenino',
                    'Masculino' => 'Masculino',
                    'Otro' => 'Otro',
                ],
            ])
            ->add('bloodType', ChoiceType::class, [
                'label' => 'Grupo sanguíneo',
                'required' => false,
                'placeholder' => 'Sin especificar',
                'choices' => [
                    'O+' => 'O+',
                    'O-' => 'O-',
                    'A+' => 'A+',
                    'A-' => 'A-',
                    'B+' => 'B+',
                    'B-' => 'B-',
                    'AB+' => 'AB+',
                    'AB-' => 'AB-',
                ],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Teléfono',
                'required' => false,
                'attr' => ['placeholder' => '0991234567'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
                'required' => false,
                'attr' => ['placeholder' => 'paciente@correo.ec'],
            ])
            ->add('address', TextType::class, [
                'label' => 'Dirección',
                'required' => false,
                'attr' => ['placeholder' => 'Av. Principal y Calle 2'],
            ])
            ->add('emergencyContactName', TextType::class, [
                'label' => 'Contacto de emergencia',
                'required' => false,
            ])
            ->add('emergencyContactPhone', TelType::class, [
                'label' => 'Teléfono de emergencia',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Patient::class,
        ]);
    }
}
