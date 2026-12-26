<?php

namespace App\Controller;

use App\Repository\AppointmentRepository;
use App\Repository\BillingPaymentRepository;
use App\Repository\CashRegisterCloseRepository;
use App\Repository\ClinicalDiagnosisRepository;
use App\Repository\LabOrderRepository;
use App\Repository\PatientRepository;
use App\Repository\PharmacyItemRepository;
use App\Repository\PrescriptionRepository;
use App\Repository\SoapNoteRepository;
use App\Repository\VitalSignRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reportes')]
#[IsGranted('ROLE_USER')]
final class ReportsController extends AbstractController
{
    #[Route('/operativos', name: 'app_reports_operational', methods: ['GET'])]
    public function operational(
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
    ): Response {
        $patients = $patientRepository->findAll();
        $appointments = $appointmentRepository->findBy([], ['id' => 'DESC']);

        $byDoctor = [];
        $byStatus = [];
        foreach ($appointments as $a) {
            $doc = $a->getDoctorName() ?: 'Sin asignar';
            $byDoctor[$doc] = ($byDoctor[$doc] ?? 0) + 1;

            $st = $a->getStatus();
            $byStatus[$st] = ($byStatus[$st] ?? 0) + 1;
        }
        arsort($byDoctor);

        return $this->render('reports/operational.html.twig', [
            'totalPatients' => count($patients),
            'activePatients' => count(array_filter($patients, static fn ($p): bool => $p->isActive())),
            'totalAppointments' => count($appointments),
            'byDoctor' => $byDoctor,
            'byStatus' => $byStatus,
            'recentAppointments' => array_slice($appointments, 0, 15),
        ]);
    }

    #[Route('/clinicos', name: 'app_reports_clinical', methods: ['GET'])]
    public function clinical(
        SoapNoteRepository $soapRepository,
        ClinicalDiagnosisRepository $diagnosisRepository,
        PrescriptionRepository $prescriptionRepository,
        VitalSignRepository $vitalSignRepository,
    ): Response {
        $notes = $soapRepository->findAll();
        $signedNotes = count(array_filter($notes, static fn ($n): bool => $n->isSigned()));
        $diagnoses = $diagnosisRepository->findBy([], ['id' => 'DESC']);
        $prescriptions = $prescriptionRepository->findAll();
        $vitals = $vitalSignRepository->findAll();

        $topDiagnoses = [];
        foreach ($diagnoses as $d) {
            $key = trim(($d->getCieCode() ? $d->getCieCode().' - ' : '').$d->getDescription());
            if ($key !== '') {
                $topDiagnoses[$key] = ($topDiagnoses[$key] ?? 0) + 1;
            }
        }
        arsort($topDiagnoses);

        return $this->render('reports/clinical.html.twig', [
            'totalNotes' => count($notes),
            'signedNotes' => $signedNotes,
            'pendingNotes' => count($notes) - $signedNotes,
            'totalDiagnoses' => count($diagnoses),
            'totalPrescriptions' => count($prescriptions),
            'totalVitals' => count($vitals),
            'topDiagnoses' => array_slice($topDiagnoses, 0, 10, true),
        ]);
    }

    #[Route('/financieros', name: 'app_reports_financial', methods: ['GET'])]
    public function financial(
        BillingPaymentRepository $paymentRepository,
        CashRegisterCloseRepository $closeRepository,
    ): Response {
        $payments = $paymentRepository->findBy([], ['id' => 'DESC']);
        $closes = $closeRepository->findBy([], ['id' => 'DESC']);

        $totalCollected = 0.0;
        $totalCopay = 0.0;
        $byMethod = [];
        foreach ($payments as $p) {
            $amount = (float) $p->getTotalAmount();
            $totalCollected += $amount;
            $totalCopay += $p->getCopayAmount();
            $method = $p->getPaymentMethod();
            $byMethod[$method] = ($byMethod[$method] ?? 0.0) + $amount;
        }
        arsort($byMethod);

        return $this->render('reports/financial.html.twig', [
            'totalCollected' => $totalCollected,
            'totalCopay' => $totalCopay,
            'paymentsCount' => count($payments),
            'byMethod' => $byMethod,
            'recentCloses' => array_slice($closes, 0, 10),
        ]);
    }

    #[Route('/kpis', name: 'app_reports_kpis', methods: ['GET'])]
    public function kpis(
        AppointmentRepository $appointmentRepository,
        SoapNoteRepository $soapRepository,
        BillingPaymentRepository $paymentRepository,
        PharmacyItemRepository $pharmacyRepository,
        LabOrderRepository $labRepository,
    ): Response {
        $appointments = $appointmentRepository->findAll();
        $attended = count(array_filter($appointments, static fn ($a): bool => $a->getStatus() === 'Atendida'));
        $attendanceRate = count($appointments) > 0 ? round(($attended / count($appointments)) * 100, 1) : 0.0;

        $notes = $soapRepository->findAll();
        $signed = count(array_filter($notes, static fn ($n): bool => $n->isSigned()));
        $hceSignoffRate = count($notes) > 0 ? round(($signed / count($notes)) * 100, 1) : 0.0;

        $payments = $paymentRepository->findAll();
        $totalRevenue = array_sum(array_map(static fn ($p): float => (float) $p->getTotalAmount(), $payments));
        $avgTicket = count($payments) > 0 ? round($totalRevenue / count($payments), 2) : 0.0;

        $lowStockCount = count($pharmacyRepository->findLowStock());
        $pendingCriticalLabs = count(array_filter(
            $labRepository->findCriticalAlerts(),
            static fn ($l): bool => !$l->isCriticalAcknowledged()
        ));

        return $this->render('reports/kpis.html.twig', [
            'attendanceRate' => $attendanceRate,
            'attendedCount' => $attended,
            'totalAppointments' => count($appointments),
            'hceSignoffRate' => $hceSignoffRate,
            'signedNotes' => $signed,
            'totalNotes' => count($notes),
            'avgTicket' => $avgTicket,
            'totalRevenue' => $totalRevenue,
            'lowStockCount' => $lowStockCount,
            'pendingCriticalLabs' => $pendingCriticalLabs,
        ]);
    }

    #[Route('/exportacion', name: 'app_reports_export', methods: ['GET'])]
    public function exportIndex(): Response
    {
        return $this->render('reports/export.html.twig');
    }

    #[Route('/exportar/{dataset}.csv', name: 'app_reports_export_csv', requirements: ['dataset' => 'pacientes|citas|cobros|recetas|farmacia'], methods: ['GET'])]
    public function exportCsv(
        string $dataset,
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
    ): Response {
        $filename = sprintf('sanuvela_%s_%s.csv', $dataset, date('Ymd_His'));

        $response = new StreamedResponse(function () use (
            $dataset,
            $patientRepository,
            $appointmentRepository,
            $paymentRepository,
            $prescriptionRepository,
            $pharmacyRepository,
        ): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // BOM UTF-8 para compatibilidad con Excel
            fwrite($handle, "\xEF\xBB\xBF");

            match ($dataset) {
                'pacientes' => (static function () use ($handle, $patientRepository): void {
                    fputcsv($handle, ['NHC', 'Documento', 'Nombres', 'Apellidos', 'Teléfono', 'Correo', 'Activo']);
                    foreach ($patientRepository->findBy([], ['id' => 'DESC']) as $p) {
                        fputcsv($handle, [
                            $p->getNhc() ?? '',
                            $p->getDocumentNumber(),
                            $p->getFirstName(),
                            $p->getLastName(),
                            $p->getPhone() ?? '',
                            $p->getEmail() ?? '',
                            $p->isActive() ? 'Sí' : 'No',
                        ]);
                    }
                })(),
                'citas' => (static function () use ($handle, $appointmentRepository): void {
                    fputcsv($handle, ['ID', 'Paciente', 'Médico', 'Motivo', 'Fecha y hora', 'Estado']);
                    foreach ($appointmentRepository->findBy([], ['id' => 'DESC']) as $a) {
                        fputcsv($handle, [
                            $a->getId(),
                            $a->getPatient()?->getFullName() ?? '',
                            $a->getDoctorName(),
                            $a->getReason(),
                            $a->getScheduledAt()->format('Y-m-d H:i'),
                            $a->getStatus(),
                        ]);
                    }
                })(),
                'cobros' => (static function () use ($handle, $paymentRepository): void {
                    fputcsv($handle, ['Recibo', 'Paciente', 'Concepto', 'Total', 'Copago', 'Medio de pago', 'Fecha']);
                    foreach ($paymentRepository->findBy([], ['id' => 'DESC']) as $pay) {
                        fputcsv($handle, [
                            $pay->getReceiptNumber(),
                            $pay->getPatient()?->getFullName() ?? '',
                            $pay->getConcept(),
                            number_format((float) $pay->getTotalAmount(), 2, '.', ''),
                            number_format($pay->getCopayAmount(), 2, '.', ''),
                            $pay->getPaymentMethod(),
                            $pay->getPaidAt()->format('Y-m-d H:i'),
                        ]);
                    }
                })(),
                'recetas' => (static function () use ($handle, $prescriptionRepository): void {
                    fputcsv($handle, ['Código', 'Paciente', 'Médico', 'Medicamento', 'Dosis', 'Frecuencia', 'Días', 'Validación', 'Fecha']);
                    foreach ($prescriptionRepository->findBy([], ['id' => 'DESC']) as $rx) {
                        fputcsv($handle, [
                            $rx->getPrescriptionCode(),
                            $rx->getPatient()?->getFullName() ?? '',
                            $rx->getDoctorName(),
                            $rx->getMedication(),
                            $rx->getDosage(),
                            $rx->getFrequency(),
                            $rx->getDurationDays(),
                            $rx->getValidationStatus(),
                            $rx->getPrescribedAt()->format('Y-m-d'),
                        ]);
                    }
                })(),
                'farmacia' => (static function () use ($handle, $pharmacyRepository): void {
                    fputcsv($handle, ['Código', 'Producto', 'Categoría', 'Presentación', 'Precio', 'Stock actual', 'Stock mínimo']);
                    foreach ($pharmacyRepository->findBy([], ['id' => 'DESC']) as $item) {
                        fputcsv($handle, [
                            $item->getCode(),
                            $item->getName(),
                            $item->getCategory(),
                            $item->getPresentation(),
                            number_format($item->getUnitPrice(), 2, '.', ''),
                            $item->getCurrentStock(),
                            $item->getMinStock(),
                        ]);
                    }
                })(),
                default => null,
            };

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', sprintf('attachment; filename="%s"', $filename));

        return $response;
    }
}
