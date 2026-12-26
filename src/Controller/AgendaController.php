<?php

namespace App\Controller;

use App\Entity\Appointment;
use App\Entity\AppointmentReminder;
use App\Entity\ScheduleBlock;
use App\Entity\WaitlistEntry;
use App\Form\AppointmentReminderType;
use App\Form\AppointmentType;
use App\Form\ScheduleBlockType;
use App\Form\WaitlistEntryType;
use App\Repository\AppointmentReminderRepository;
use App\Repository\AppointmentRepository;
use App\Repository\ScheduleBlockRepository;
use App\Repository\WaitlistEntryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/agenda')]
#[IsGranted('ROLE_USER')]
final class AgendaController extends AbstractController
{
    #[Route('/horarios', name: 'app_agenda_schedules', methods: ['GET'])]
    public function schedules(ScheduleBlockRepository $scheduleRepository): Response
    {
        return $this->render('agenda/schedules.html.twig', [
            'blocks' => $scheduleRepository->findBy([], ['blockDate' => 'DESC', 'startTime' => 'ASC']),
        ]);
    }

    #[Route('/horarios/nuevo', name: 'app_agenda_schedule_new', methods: ['GET', 'POST'])]
    public function newSchedule(Request $request, EntityManagerInterface $entityManager): Response
    {
        $block = new ScheduleBlock();
        $form = $this->createForm(ScheduleBlockType::class, $block);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($block);
            $entityManager->flush();
            $this->addFlash('success', 'Horario o bloqueo guardado.');

            return $this->respondFormSuccess($request, 'app_agenda_schedules');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/schedule_form.html.twig',
            'agenda/schedule_form.html.twig',
            ['formAction' => $this->generateUrl('app_agenda_schedule_new'), 'isEdit' => false],
        );
    }

    #[Route('/horarios/{id}/editar', name: 'app_agenda_schedule_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editSchedule(
        ScheduleBlock $block,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(ScheduleBlockType::class, $block);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Horario actualizado.');

            return $this->respondFormSuccess($request, 'app_agenda_schedules');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/schedule_form.html.twig',
            'agenda/schedule_form.html.twig',
            [
                'formAction' => $this->generateUrl('app_agenda_schedule_edit', ['id' => $block->getId()]),
                'isEdit' => true,
            ],
        );
    }

    #[Route('/citas', name: 'app_agenda_appointments', methods: ['GET'])]
    public function appointments(Request $request, AppointmentRepository $appointmentRepository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('agenda/appointments.html.twig', [
            'appointments' => $appointmentRepository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/citas/nueva', name: 'app_agenda_appointment_new', methods: ['GET', 'POST'])]
    public function newAppointment(Request $request, EntityManagerInterface $entityManager): Response
    {
        $appointment = new Appointment();
        $form = $this->createForm(AppointmentType::class, $appointment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($appointment);
            $entityManager->flush();
            $this->addFlash('success', 'Cita registrada correctamente.');

            return $this->respondFormSuccess($request, 'app_agenda_appointments');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/appointment_form.html.twig',
            'agenda/appointment_form.html.twig',
            ['formAction' => $this->generateUrl('app_agenda_appointment_new'), 'isEdit' => false],
        );
    }

    #[Route('/citas/{id}/editar', name: 'app_agenda_appointment_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editAppointment(
        Appointment $appointment,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(AppointmentType::class, $appointment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Cita actualizada.');

            return $this->respondFormSuccess($request, 'app_agenda_appointments');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/appointment_form.html.twig',
            'agenda/appointment_form.html.twig',
            [
                'formAction' => $this->generateUrl('app_agenda_appointment_edit', ['id' => $appointment->getId()]),
                'isEdit' => true,
            ],
        );
    }

    #[Route('/espera', name: 'app_agenda_waitlist', methods: ['GET'])]
    public function waitlist(WaitlistEntryRepository $waitlistRepository): Response
    {
        return $this->render('agenda/waitlist.html.twig', [
            'entries' => $waitlistRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/espera/nuevo', name: 'app_agenda_waitlist_new', methods: ['GET', 'POST'])]
    public function newWaitlist(Request $request, EntityManagerInterface $entityManager): Response
    {
        $entry = new WaitlistEntry();
        $form = $this->createForm(WaitlistEntryType::class, $entry);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($entry);
            $entityManager->flush();
            $this->addFlash('success', 'Paciente agregado a lista de espera.');

            return $this->respondFormSuccess($request, 'app_agenda_waitlist');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/waitlist_form.html.twig',
            'agenda/waitlist_form.html.twig',
            ['formAction' => $this->generateUrl('app_agenda_waitlist_new')],
        );
    }

    #[Route('/espera/{id}/estado', name: 'app_agenda_waitlist_status', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function updateWaitlistStatus(
        WaitlistEntry $entry,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('waitlist_status_'.$entry->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $entry->setStatus($entry->getStatus() === 'En espera' ? 'Asignada' : 'En espera');
        $entityManager->flush();
        $this->addFlash('success', 'Estado en lista de espera actualizado.');

        return $this->redirectToRoute('app_agenda_waitlist');
    }

    #[Route('/sala', name: 'app_agenda_checkin', methods: ['GET'])]
    public function checkin(AppointmentRepository $appointmentRepository): Response
    {
        return $this->render('agenda/checkin.html.twig', [
            'appointments' => $appointmentRepository->findBy([], ['scheduledAt' => 'ASC']),
        ]);
    }

    #[Route('/sala/{id}/check-in', name: 'app_agenda_checkin_action', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function checkinAction(
        Appointment $appointment,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('checkin_'.$appointment->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $nextStatus = (string) $request->request->get('status', 'En sala');
        if (!in_array($nextStatus, ['En sala', 'Atendida', 'Cancelada'], true)) {
            $nextStatus = 'En sala';
        }

        if ($nextStatus === 'En sala' && $appointment->getCheckedInAt() === null) {
            $appointment->setCheckedInAt(new \DateTimeImmutable());
        }

        $appointment->setStatus($nextStatus);
        $entityManager->flush();
        $this->addFlash('success', sprintf('Cita marcada como "%s".', $nextStatus));

        return $this->redirectToRoute('app_agenda_checkin');
    }

    #[Route('/recordatorios', name: 'app_agenda_reminders', methods: ['GET'])]
    public function reminders(AppointmentReminderRepository $reminderRepository): Response
    {
        return $this->render('agenda/reminders.html.twig', [
            'reminders' => $reminderRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/recordatorios/nuevo', name: 'app_agenda_reminder_new', methods: ['GET', 'POST'])]
    public function newReminder(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reminder = new AppointmentReminder();
        $form = $this->createForm(AppointmentReminderType::class, $reminder);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reminder);
            $entityManager->flush();
            $this->addFlash('success', 'Recordatorio programado.');

            return $this->respondFormSuccess($request, 'app_agenda_reminders');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'agenda/partials/reminder_form.html.twig',
            'agenda/reminder_form.html.twig',
            ['formAction' => $this->generateUrl('app_agenda_reminder_new')],
        );
    }

    #[Route('/recordatorios/{id}/enviar', name: 'app_agenda_reminder_send', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function markReminderSent(
        AppointmentReminder $reminder,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('send_reminder_'.$reminder->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $reminder->setStatus('Enviado');
        $reminder->setSentAt(new \DateTimeImmutable());
        $entityManager->flush();
        $this->addFlash('success', 'Recordatorio marcado como enviado.');

        return $this->redirectToRoute('app_agenda_reminders');
    }

    private function respondFormSuccess(Request $request, string $redirectRoute): Response
    {
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'success' => true,
                'redirect' => $this->generateUrl($redirectRoute),
            ]);
        }

        return $this->redirectToRoute($redirectRoute);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function renderModalOrPage(
        Request $request,
        FormInterface $form,
        string $partialTemplate,
        string $pageTemplate,
        array $context,
    ): Response {
        if ($request->isXmlHttpRequest()) {
            $status = $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;

            return $this->render($partialTemplate, [
                ...$context,
                'form' => $form,
                'isModal' => true,
            ], new Response(status: $status));
        }

        return $this->render($pageTemplate, [
            ...$context,
            'form' => $form,
        ]);
    }
}
