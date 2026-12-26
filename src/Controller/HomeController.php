<?php

namespace App\Controller;

use App\Entity\Appointment;
use App\Entity\BillingPayment;
use App\Entity\Patient;
use App\Entity\SoapNote;
use App\Entity\VitalSign;
use App\Repository\AppointmentRepository;
use App\Repository\PrescriptionRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        EntityManagerInterface $em,
        AppointmentRepository $appointmentRepository,
        PrescriptionRepository $prescriptionRepository,
        UserRepository $userRepository,
    ): Response {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $patientStats = $em->createQuery(
            'SELECT COUNT(p.id) AS total,
                    SUM(CASE WHEN p.isActive = true THEN 1 ELSE 0 END) AS activeCount,
                    SUM(CASE WHEN p.nhc IS NOT NULL AND p.nhc <> \'\' THEN 1 ELSE 0 END) AS nhcCount
             FROM '.Patient::class.' p'
        )->getSingleResult();

        $totalPatients = (int) ($patientStats['total'] ?? 0);
        $activePatients = (int) ($patientStats['activeCount'] ?? 0);
        $nhcPatients = (int) ($patientStats['nhcCount'] ?? 0);

        $appointmentStatusCounts = [
            'Programada' => 0,
            'Confirmada' => 0,
            'En sala' => 0,
            'Atendida' => 0,
            'Cancelada' => 0,
        ];
        $totalAppointments = 0;
        $appointmentRows = $em->createQuery(
            'SELECT a.status AS status, COUNT(a.id) AS cnt FROM '.Appointment::class.' a GROUP BY a.status'
        )->getArrayResult();
        foreach ($appointmentRows as $row) {
            $cnt = (int) $row['cnt'];
            $totalAppointments += $cnt;
            $status = (string) $row['status'];
            if (isset($appointmentStatusCounts[$status])) {
                $appointmentStatusCounts[$status] = $cnt;
            }
        }

        $soapStats = $em->createQuery(
            'SELECT COUNT(s.id) AS total,
                    SUM(CASE WHEN s.isSigned = true THEN 1 ELSE 0 END) AS signedCount
             FROM '.SoapNote::class.' s'
        )->getSingleResult();
        $soapCount = (int) ($soapStats['total'] ?? 0);
        $signedSoapCount = (int) ($soapStats['signedCount'] ?? 0);
        $pendingSoapCount = $soapCount - $signedSoapCount;
        $soapCompletionRate = $soapCount > 0
            ? (int) round(($signedSoapCount / $soapCount) * 100)
            : 0;

        $prescriptionsCount = $prescriptionRepository->count([]);

        $triageCounts = [
            'Nivel I' => 0,
            'Nivel II' => 0,
            'Nivel III' => 0,
            'Nivel IV' => 0,
            'Nivel V' => 0,
        ];
        $triageRows = $em->createQuery(
            'SELECT v.triageLevel AS level, COUNT(v.id) AS cnt FROM '.VitalSign::class.' v GROUP BY v.triageLevel'
        )->getArrayResult();
        foreach ($triageRows as $row) {
            $level = (string) $row['level'];
            $cnt = (int) $row['cnt'];
            foreach (array_keys($triageCounts) as $prefix) {
                if (str_starts_with($level, $prefix)) {
                    $triageCounts[$prefix] += $cnt;
                    break;
                }
            }
        }

        $totalRevenue = 0.0;
        $paymentsCount = 0;
        $paymentMethodCounts = [
            'Efectivo' => 0,
            'Tarjeta débito/crédito' => 0,
            'Transferencia bancaria' => 0,
            'Cheque' => 0,
            'Billetera digital' => 0,
        ];
        $paymentRows = $em->createQuery(
            'SELECT p.paymentMethod AS method, COUNT(p.id) AS cnt, COALESCE(SUM(p.totalAmount), 0) AS revenue
             FROM '.BillingPayment::class.' p
             GROUP BY p.paymentMethod'
        )->getArrayResult();
        foreach ($paymentRows as $row) {
            $cnt = (int) $row['cnt'];
            $paymentsCount += $cnt;
            $totalRevenue += (float) $row['revenue'];
            $method = (string) $row['method'];
            if (isset($paymentMethodCounts[$method])) {
                $paymentMethodCounts[$method] = $cnt;
            }
        }

        $usersCount = $userRepository->count([]);
        $recentAppointments = $appointmentRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('home/index.html.twig', [
            'totalPatients' => $totalPatients,
            'activePatients' => $activePatients,
            'nhcPatients' => $nhcPatients,
            'totalAppointments' => $totalAppointments,
            'inRoomOrConfirmedAppointments' => $appointmentStatusCounts['Confirmada'] + $appointmentStatusCounts['En sala'],
            'canceledAppointments' => $appointmentStatusCounts['Cancelada'],
            'soapCount' => $soapCount,
            'prescriptionsCount' => $prescriptionsCount,
            'totalRevenue' => $totalRevenue,
            'paymentsCount' => $paymentsCount,
            'usersCount' => $usersCount,
            'soapCompletionRate' => $soapCompletionRate,
            'recentAppointments' => $recentAppointments,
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
