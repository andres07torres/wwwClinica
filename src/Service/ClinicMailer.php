<?php

namespace App\Service;

use App\Entity\Appointment;
use App\Entity\BillingPayment;
use App\Entity\Prescription;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Twig\Environment;

/**
 * Envía y renderiza correos institucionales de Sanuvela con plantilla HTML corporativa.
 */
final class ClinicMailer
{
    private const DEFAULT_FROM_EMAIL = 'notificaciones@sanuvela.ec';
    private const DEFAULT_FROM_NAME = 'Sanuvela Clínica';

    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly Environment $twig,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function sendPaymentNotification(BillingPayment $payment): bool
    {
        $patient = $payment->getPatient();
        $emailAddress = trim((string) ($patient?->getEmail() ?? ''));
        if ($emailAddress === '') {
            return false;
        }

        $html = $this->renderTemplate('emails/payment_confirmation.html.twig', [
            'receiptNumber' => $payment->getReceiptNumber(),
            'patientName' => $patient?->getFullName() ?? 'Paciente',
            'paidAt' => $payment->getPaidAt() ?? new \DateTimeImmutable(),
            'concept' => $payment->getConcept(),
            'copayAmount' => (float) $payment->getCopayAmount(),
            'paymentMethod' => $payment->getPaymentMethod(),
            'totalAmount' => (float) $payment->getTotalAmount(),
        ]);

        $this->sendHtmlEmail(
            $emailAddress,
            $patient?->getFullName() ?? 'Paciente',
            sprintf('Comprobante de pago %s | Sanuvela Clínica', (string) $payment->getReceiptNumber()),
            $html,
        );

        return true;
    }

    public function sendAppointmentNotification(Appointment $appointment): bool
    {
        $patient = $appointment->getPatient();
        $emailAddress = trim((string) ($patient?->getEmail() ?? ''));
        if ($emailAddress === '') {
            return false;
        }

        $html = $this->renderTemplate('emails/appointment_notification.html.twig', [
            'patientName' => $patient?->getFullName() ?? 'Paciente',
            'scheduledAt' => $appointment->getScheduledAt() ?? new \DateTimeImmutable(),
            'doctorName' => $appointment->getDoctorName() ?? 'Por asignar',
            'specialty' => $appointment->getSpecialty() ?? 'Consulta General',
            'room' => $appointment->getRoom(),
            'status' => $appointment->getStatus(),
        ]);

        $this->sendHtmlEmail(
            $emailAddress,
            $patient?->getFullName() ?? 'Paciente',
            'Recordatorio de cita médica | Sanuvela Clínica',
            $html,
        );

        return true;
    }

    public function sendPrescriptionNotification(Prescription $prescription): bool
    {
        $patient = $prescription->getPatient();
        $emailAddress = trim((string) ($patient?->getEmail() ?? ''));
        if ($emailAddress === '') {
            return false;
        }

        $html = $this->renderTemplate('emails/prescription_ready.html.twig', [
            'prescriptionCode' => $prescription->getPrescriptionCode(),
            'patientName' => $patient?->getFullName() ?? 'Paciente',
            'doctorName' => $prescription->getDoctorName() ?? 'Médico tratante',
            'medication' => $prescription->getMedication() ?? '',
            'dosage' => $prescription->getDosage() ?? '',
            'frequency' => $prescription->getFrequency() ?? '',
            'duration' => sprintf('%d días', $prescription->getDurationDays()),
            'instructions' => $prescription->getInstructions(),
        ]);

        $this->sendHtmlEmail(
            $emailAddress,
            $patient?->getFullName() ?? 'Paciente',
            sprintf('Receta médica %s | Sanuvela Clínica', (string) $prescription->getPrescriptionCode()),
            $html,
        );

        return true;
    }

    /**
     * @param array<string, string> $details
     */
    public function sendGeneralNotification(
        string $toEmail,
        string $recipientName,
        string $subject,
        string $title,
        string $message,
        array $details = [],
        string $category = 'Notificación',
        ?string $ctaLabel = null,
        ?string $ctaUrl = null,
    ): bool {
        $toEmail = trim($toEmail);
        if ($toEmail === '') {
            return false;
        }

        $html = $this->renderTemplate('emails/general_notification.html.twig', [
            'recipientName' => $recipientName,
            'title' => $title,
            'message' => $message,
            'details' => $details,
            'category' => $category,
            'ctaLabel' => $ctaLabel,
            'ctaUrl' => $ctaUrl,
        ]);

        $this->sendHtmlEmail($toEmail, $recipientName, $subject, $html);

        return true;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function renderTemplate(string $template, array $context = []): string
    {
        $context['logoDataUri'] = $this->loadLogoDataUri();

        return $this->twig->render($template, $context);
    }

    private function sendHtmlEmail(string $toEmail, string $toName, string $subject, string $html): void
    {
        $email = (new Email())
            ->from(new Address(self::DEFAULT_FROM_EMAIL, self::DEFAULT_FROM_NAME))
            ->to(new Address($toEmail, $toName))
            ->subject($subject)
            ->html($html);

        $this->mailer->send($email);
    }

    private function loadLogoDataUri(): ?string
    {
        $logoPath = $this->projectDir.'/public/images/logos/sanuvela-horizontal-blanco-240.webp';
        if (!is_file($logoPath)) {
            return null;
        }

        $raw = file_get_contents($logoPath);
        if ($raw === false) {
            return null;
        }

        return 'data:image/webp;base64,'.base64_encode($raw);
    }
}
