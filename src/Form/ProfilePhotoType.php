<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;

class ProfilePhotoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('avatarFile', FileType::class, [
            'label' => 'Foto de perfil (JPG, PNG o WebP, máx. 2 MB)',
            'mapped' => false,
            'constraints' => [
                new NotNull(message: 'Seleccione una imagen.'),
                new Image(
                    maxSize: '2M',
                    mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                    mimeTypesMessage: 'Solo se permiten imágenes JPG, PNG o WebP.',
                ),
            ],
            'attr' => ['accept' => 'image/jpeg,image/png,image/webp'],
        ]);
    }
}
