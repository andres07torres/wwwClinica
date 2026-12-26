<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use App\Repository\BillingPaymentRepository;
use App\Repository\PatientRepository;
use App\Repository\PrescriptionRepository;
use App\Repository\SoapNoteRepository;
use App\Repository\UserRepository;
use App\Repository\VitalSignRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        SoapNoteRepository $soapNoteRepository,
        PrescriptionRepository $prescriptionRepository,
        VitalSignRepository $vitalSignRepository,
        BillingPaymentRepository $billingPaymentRepository,
        UserRepository $userRepository,
    ): Response {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $patients = $patientRepository->findAll();
        $activePatients = count(array_filter($patients, static fn ($p): bool => $p->isActive()));
        $nhcPatients = count(array_filter($patients, static fn ($p): bool => $p->getNhc() !== null && $p->getNhc() !== ''));

        $appointments = $appointmentRepository->findBy([], ['id' => 'DESC']);
        $appointmentStatusCounts = [
            'Programada' => 0,
            'Confirmada' => 0,
            'En sala' => 0,
            'Atendida' => 0,
            'Cancelada' => 0,
        ];
        foreach ($appointments as $appt) {
            $status = $appt->getStatus();
            if (isset($appointmentStatusCounts[$status])) {
                ++$appointmentStatusCounts[$status];
            }
        }

        $soapNotes = $soapNoteRepository->findAll();
        $signedSoapCount = count(array_filter($soapNotes, static fn ($n): bool => $n->isSigned()));
        $pendingSoapCount = count($soapNotes) - $signedSoapCount;
        $soapCompletionRate = count($soapNotes) > 0
            ? (int) round(($signedSoapCount / count($soapNotes)) * 100)
            : 0;

        $prescriptionsCount = count($prescriptionRepository->findAll());

        $vitals = $vitalSignRepository->findAll();
        $triageCounts = [
            'Nivel I' => 0,
            'Nivel II' => 0,
            'Nivel III' => 0,
            'Nivel IV' => 0,
            'Nivel V' => 0,
        ];
        foreach ($vitals as $v) {
            $level = $v->getTriageLevel();
            foreach (array_keys($triageCounts) as $prefix) {
                if (str_starts_with($level, $prefix)) {
                    ++$triageCounts[$prefix];
                    break;
                }
            }
        }

        $payments = $billingPaymentRepository->findAll();
        $totalRevenue = 0.0;
        $paymentMethodCounts = [
            'Efectivo' => 0,
            'Tarjeta débito/crédito' => 0,
            'Transferencia bancaria' => 0,
            'Cheque' => 0,
            'Billetera digital' => 0,
        ];
        foreach ($payments as $p) {
            $totalRevenue += (float) $p->getTotalAmount();
            $method = $p->getPaymentMethod();
            if (isset($paymentMethodCounts[$method])) {
                ++$paymentMethodCounts[$method];
            }
        }

        $usersCount = count($userRepository->findAll());

        return $this->render('home/index.html.twig', [
            'totalPatients' => count($patients),
            'activePatients' => $activePatients,
            'nhcPatients' => $nhcPatients,
            'totalAppointments' => count($appointments),
            'inRoomOrConfirmedAppointments' => $appointmentStatusCounts['Confirmada'] + $appointmentStatusCounts['En sala'],
            'canceledAppointments' => $appointmentStatusCounts['Cancelada'],
            'soapCount' => count($soapNotes),
            'prescriptionsCount' => $prescriptionsCount,
            'totalRevenue' => $totalRevenue,
            'paymentsCount' => count($payments),
            'usersCount' => $usersCount,
            'soapCompletionRate' => $soapCompletionRate,
            'recentAppointments' => array_slice($appointments, 0, 5),
            'chartData' => [
                'appointmentStatus' => $appointmentStatusCounts,
                'hceSignoff' => [
                    'Firmadas' => $signedSoapCount,
                    'Pendientes' => $pendingSoapCount,
                ],
                'triage' => $triageCounts,
                'paymentMethods' => $paymentMethodCounts,
            ],
        ]);
    }
}
