<?php

namespace App\Form;

use App\Entity\LabOrder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class LabDicomType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('modality', ChoiceType::class, [
                'label' => 'Modalidad DICOM',
                'choices' => [
                    'CR / DX (Rayos X)' => 'DX',
                    'US (Ecografía)' => 'US',
                    'CT (Tomografía)' => 'CT',
                    'MR (Resonancia Magnética)' => 'MR',
                    'MG (Mamografía)' => 'MG',
                ],
                'constraints' => [new NotBlank(message: 'Seleccione la modalidad DICOM.')],
            ])
            ->add('studyUid', TextType::class, [
                'label' => 'Study Instance UID',
                'attr' => ['placeholder' => '1.2.840.113619.2.55.3.604688119.868'],
                'constraints' => [new NotBlank(message: 'Ingrese el Study UID del estudio.')],
            ])
            ->add('pacsUrl', UrlType::class, [
                'label' => 'Enlace directo PACS / OHIF (opcional)',
                'required' => false,
                'attr' => ['placeholder' => 'https://pacs.sanuvela.local/viewer?StudyInstanceUIDs=...'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LabOrder::class,
        ]);
    }
}
