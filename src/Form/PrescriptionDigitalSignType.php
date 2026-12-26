<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;

class PrescriptionDigitalSignType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('p12File', FileType::class, [
                'label' => 'Certificado digital (.p12 / .pfx)',
                'mapped' => false,
                'constraints' => [
                    new NotNull(message: 'Seleccione el archivo .p12 de firma electrónica.'),
                    new File(
                        maxSize: '5M',
                        extensions: ['p12', 'pfx'],
                        extensionsMessage: 'Solo se permiten certificados .p12 o .pfx.',
                    ),
                ],
                'attr' => ['accept' => '.p12,.pfx'],
            ])
            ->add('p12Password', PasswordType::class, [
                'label' => 'Contraseña del certificado',
                'mapped' => false,
                'constraints' => [
                    new NotBlank(message: 'Ingrese la contraseña del certificado .p12.'),
                ],
                'attr' => ['autocomplete' => 'off', 'placeholder' => 'Contraseña de su firma electrónica'],
            ]);
    }
}
