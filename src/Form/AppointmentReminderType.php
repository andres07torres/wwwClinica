<?php

namespace App\Form;

use App\Entity\Appointment;
use App\Entity\AppointmentReminder;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentReminderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('appointment', EntityType::class, [
                'class' => Appointment::class,
                'label' => 'Cita programada',
                'placeholder' => 'Seleccione una cita...',
                'choice_label' => static fn (Appointment $a): string => sprintf(
                    '%s - %s (%s)',
                    $a->getPatient()?->getFullName() ?? 'Paciente',
                    $a->getScheduledAt()?->format('d/m/Y H:i') ?? '',
                    $a->getDoctorName() ?? '',
                ),
                'query_builder' => static fn (EntityRepository $er) => $er->createQueryBuilder('a')
                    ->join('a.patient', 'p')
                    ->orderBy('a.scheduledAt', 'DESC'),
            ])
            ->add('channel', ChoiceType::class, [
                'label' => 'Canal',
                'choices' => [
                    'WhatsApp' => 'WhatsApp',
                    'Correo electrónico' => 'Correo',
                    'SMS' => 'SMS',
                    'Llamada' => 'Llamada',
                ],
            ])
            ->add('scheduledFor', DateTimeType::class, [
                'label' => 'Programado para',
                'widget' => 'single_text',
            ])
            ->add('message', TextType::class, [
                'label' => 'Mensaje',
                'required' => false,
                'attr' => ['placeholder' => 'Recordatorio de cita médica en Sanuvela'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AppointmentReminder::class,
        ]);
    }
}
