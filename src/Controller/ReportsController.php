<?php

namespace App\Controller;

use App\Entity\User;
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
use Symfony\Component\DependencyInjection\Attribute\Autowire;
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
            $key = trim(($d->getCode() ? $d->getCode().' - ' : '').$d->getDescription());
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
    public function exportIndex(
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
    ): Response {
        return $this->render('reports/export.html.twig', [
            'counts' => [
                'pacientes' => $patientRepository->count([]),
                'citas' => $appointmentRepository->count([]),
                'cobros' => $paymentRepository->count([]),
                'recetas' => $prescriptionRepository->count([]),
                'farmacia' => $pharmacyRepository->count([]),
            ],
        ]);
    }

    #[Route('/exportar/{dataset}.xls', name: 'app_reports_export_excel', requirements: ['dataset' => 'pacientes|citas|cobros|recetas|farmacia'], methods: ['GET'])]
    public function exportExcel(
        string $dataset,
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $payload = $this->buildExportPayload(
            $dataset,
            $patientRepository,
            $appointmentRepository,
            $paymentRepository,
            $prescriptionRepository,
            $pharmacyRepository,
            $projectDir,
        );
        $payload['isExcel'] = true;

        $html = $this->renderView('reports/export_sheet.html.twig', $payload);
        $filename = sprintf('sanuvela_%s_%s.xls', $dataset, date('Ymd_His'));

        return new Response("\xEF\xBB\xBF".$html, Response::HTTP_OK, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
        ]);
    }

    #[Route('/imprimir/{dataset}', name: 'app_reports_export_print', requirements: ['dataset' => 'pacientes|citas|cobros|recetas|farmacia'], methods: ['GET'])]
    public function exportPrint(
        string $dataset,
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $payload = $this->buildExportPayload(
            $dataset,
            $patientRepository,
            $appointmentRepository,
            $paymentRepository,
            $prescriptionRepository,
            $pharmacyRepository,
            $projectDir,
        );
        $payload['isExcel'] = false;

        return $this->render('reports/export_sheet.html.twig', $payload);
    }

    #[Route('/exportar/{dataset}.csv', name: 'app_reports_export_csv', requirements: ['dataset' => 'pacientes|citas|cobros|recetas|farmacia'], methods: ['GET'])]
    public function exportCsv(
        string $dataset,
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $payload = $this->buildExportPayload(
            $dataset,
            $patientRepository,
            $appointmentRepository,
            $paymentRepository,
            $prescriptionRepository,
            $pharmacyRepository,
            $projectDir,
        );
        $filename = sprintf('sanuvela_%s_%s.csv', $dataset, date('Ymd_His'));

        $response = new StreamedResponse(static function () use ($payload): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $payload['headers']);
            foreach ($payload['rows'] as $row) {
                fputcsv($handle, $row);
            }
            if ($payload['totalsRow'] !== null) {
                fputcsv($handle, $payload['totalsRow']);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', sprintf('attachment; filename="%s"', $filename));

        return $response;
    }

    /**
     * @return array{
     *     dataset: string,
     *     title: string,
     *     generatedAt: string,
     *     generatedBy: string,
     *     logoBase64: string|null,
     *     headers: list<string>,
     *     rows: list<list<int|string>>,
     *     totalsRow: list<int|string>|null
     * }
     */
    private function buildExportPayload(
        string $dataset,
        PatientRepository $patientRepository,
        AppointmentRepository $appointmentRepository,
        BillingPaymentRepository $paymentRepository,
        PrescriptionRepository $prescriptionRepository,
        PharmacyItemRepository $pharmacyRepository,
        string $projectDir,
    ): array {
        $user = $this->getUser();
        $generatedBy = $user instanceof User && $user->getFullName()
            ? $user->getFullName()
            : ($user?->getUserIdentifier() ?? 'Sistema');

        $logoPath = $projectDir.'/public/images/logos/sanuvela-horizontal-white-240.webp';
        $logoBase64 = is_file($logoPath)
            ? 'data:image/webp;base64,'.base64_encode((string) file_get_contents($logoPath))
            : null;

        $title = '';
        $headers = [];
        $rows = [];
        $totalsRow = null;

        switch ($dataset) {
            case 'pacientes':
                $title = 'PADRÓN DE PACIENTES';
                $headers = ['N.°', 'NHC', 'Tipo Doc.', 'Documento', 'Nombres', 'Apellidos', 'Género', 'Teléfono', 'Correo Electrónico', 'Estado'];
                foreach ($patientRepository->findBy([], ['id' => 'DESC']) as $idx => $p) {
                    $rows[] = [
                        $idx + 1,
                        $p->getNhc() ?? 'Sin asignar',
                        $p->getDocumentType(),
                        $p->getDocumentNumber(),
                        $p->getFirstName(),
                        $p->getLastName(),
                        $p->getGender(),
                        $p->getPhone() ?: '—',
                        $p->getEmail() ?: '—',
                        $p->isActive() ? 'Activo' : 'Inactivo',
                    ];
                }
                break;

            case 'citas':
                $title = 'AGENDA DE CITAS Y TURNOS';
                $headers = ['N.°', 'Paciente', 'NHC / Doc.', 'Especialidad', 'Médico', 'Consultorio', 'Motivo', 'Fecha y Hora', 'Estado'];
                foreach ($appointmentRepository->findBy([], ['id' => 'DESC']) as $idx => $a) {
                    $p = $a->getPatient();
                    $rows[] = [
                        $idx + 1,
                        $p?->getFullName() ?? '—',
                        $p?->getNhc() ?? $p?->getDocumentNumber() ?? '—',
                        $a->getSpecialty(),
                        $a->getDoctorName(),
                        $a->getRoom() ?: '—',
                        $a->getReason() ?: 'Consulta externa',
                        $a->getScheduledAt()->format('d/m/Y H:i'),
                        $a->getStatus(),
                    ];
                }
                break;

            case 'cobros':
                $title = 'REPORTE DE COBROS Y COPAGOS';
                $headers = ['N.°', 'Recibo', 'Paciente', 'Concepto', 'Total (USD)', 'Copago (USD)', 'Medio de Pago', 'Cajero', 'Fecha y Hora'];
                $sumTotal = 0.0;
                $sumCopay = 0.0;
                foreach ($paymentRepository->findBy([], ['id' => 'DESC']) as $idx => $pay) {
                    $tot = (float) $pay->getTotalAmount();
                    $cop = $pay->getCopayAmount();
                    $sumTotal += $tot;
                    $sumCopay += $cop;
                    $rows[] = [
                        $idx + 1,
                        $pay->getReceiptNumber(),
                        $pay->getPatient()?->getFullName() ?? '—',
                        $pay->getConcept(),
                        '$'.number_format($tot, 2),
                        '$'.number_format($cop, 2),
                        $pay->getPaymentMethod(),
                        $pay->getCashierName(),
                        $pay->getPaidAt()->format('d/m/Y H:i'),
                    ];
                }
                $totalsRow = ['', '', '', 'TOTALES:', '$'.number_format($sumTotal, 2), '$'.number_format($sumCopay, 2), '', '', ''];
                break;

            case 'recetas':
                $title = 'RECETAS ELECTRÓNICAS (e-Rx)';
                $headers = ['N.°', 'Código RX', 'Paciente', 'Médico', 'Medicamento', 'Dosis', 'Frecuencia', 'Días', 'Validación', 'Firma .p12', 'Fecha'];
                foreach ($prescriptionRepository->findBy([], ['id' => 'DESC']) as $idx => $rx) {
                    $rows[] = [
                        $idx + 1,
                        $rx->getPrescriptionCode(),
                        $rx->getPatient()?->getFullName() ?? '—',
                        $rx->getDoctorName(),
                        $rx->getMedication(),
                        $rx->getDosage(),
                        $rx->getFrequency(),
                        $rx->getDurationDays(),
                        $rx->getValidationStatus(),
                        $rx->isDigitallySigned() ? ('Firmada: '.$rx->getDigitalSignerCn()) : 'Sin firma',
                        $rx->getPrescribedAt()->format('d/m/Y'),
                    ];
                }
                break;

            case 'farmacia':
                $title = 'INVENTARIO DE FARMACIA E INSUMOS';
                $headers = ['N.°', 'Código', 'Producto', 'Categoría', 'Presentación', 'Precio Unit.', 'Stock Actual', 'Stock Mínimo', 'Valorización', 'Estado Stock'];
                $sumStock = 0;
                $sumValue = 0.0;
                foreach ($pharmacyRepository->findBy([], ['id' => 'DESC']) as $idx => $item) {
                    $val = $item->getUnitPrice() * $item->getCurrentStock();
                    $sumStock += $item->getCurrentStock();
                    $sumValue += $val;
                    $rows[] = [
                        $idx + 1,
                        $item->getCode(),
                        $item->getName(),
                        $item->getCategory(),
                        $item->getPresentation(),
                        '$'.number_format($item->getUnitPrice(), 2),
                        $item->getCurrentStock(),
                        $item->getMinStock(),
                        '$'.number_format($val, 2),
                        $item->getCurrentStock() <= $item->getMinStock() ? 'Stock Bajo' : 'Normal',
                    ];
                }
                $totalsRow = ['', '', '', '', '', 'TOTALES:', $sumStock, '', '$'.number_format($sumValue, 2), ''];
                break;
        }

        return [
            'dataset' => $dataset,
            'title' => $title,
            'generatedAt' => date('d/m/Y H:i'),
            'generatedBy' => $generatedBy,
            'logoBase64' => $logoBase64,
            'headers' => $headers,
            'rows' => $rows,
            'totalsRow' => $totalsRow,
        ];
    }
}
