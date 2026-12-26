<?php

namespace App\Command;

use App\Entity\Appointment;
use App\Entity\AppointmentReminder;
use App\Entity\AuditLog;
use App\Entity\BillingPayment;
use App\Entity\BillingTariff;
use App\Entity\CashRegisterClose;
use App\Entity\ClinicalAnamnesis;
use App\Entity\ClinicalCatalogItem;
use App\Entity\ClinicalDiagnosis;
use App\Entity\ClinicalHistoryItem;
use App\Entity\ClinicalScale;
use App\Entity\ClinicalTemplate;
use App\Entity\ClinicLocation;
use App\Entity\CreditNote;
use App\Entity\DoctorProfile;
use App\Entity\ElectronicInvoice;
use App\Entity\FluidBalance;
use App\Entity\InsuranceAuthorization;
use App\Entity\InsuranceEligibility;
use App\Entity\InsuranceGlosa;
use App\Entity\InsurancePlan;
use App\Entity\InsuranceSettlement;
use App\Entity\LabOrder;
use App\Entity\MedicationAdministration;
use App\Entity\NursingEvolution;
use App\Entity\Patient;
use App\Entity\PatientAllergy;
use App\Entity\PatientConsent;
use App\Entity\PatientInsurance;
use App\Entity\PaymentMethodConfig;
use App\Entity\PharmacyBatch;
use App\Entity\PharmacyItem;
use App\Entity\PharmacyMovement;
use App\Entity\Prescription;
use App\Entity\RoleProfile;
use App\Entity\ScheduleBlock;
use App\Entity\SoapNote;
use App\Entity\VitalSign;
use App\Entity\WaitlistEntry;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed:demo',
    description: 'Inserta registros de muestra realistas en todos los módulos del sistema.',
)]
final class SeedDemoDataCommand extends Command
{
    private const BATCH_SIZE = 200;

    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('count', 'c', InputOption::VALUE_OPTIONAL, 'Cantidad de registros por módulo', 1000);
        $this->addOption('submodules-only', null, InputOption::VALUE_NONE, 'Poblar únicamente los submódulos secundarios usando registros existentes');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $count = max(1, (int) $input->getOption('count'));
        $submodulesOnly = (bool) $input->getOption('submodules-only');
        $tag = substr(bin2hex(random_bytes(3)), 0, 5);

        $this->em->getConnection()->getConfiguration()->setMiddlewares([]);

        $firstNames = ['Carlos', 'María', 'José', 'Ana', 'Luis', 'Sofía', 'Diego', 'Valentina', 'Andrés', 'Camila', 'Jorge', 'Lucía'];
        $lastNames = ['García', 'Rodríguez', 'Martínez', 'López', 'González', 'Pérez', 'Sánchez', 'Ramírez', 'Torres', 'Flores', 'Vega', 'Mendoza'];
        $doctors = ['Dr. Carlos Mendoza', 'Dra. Ana Pérez', 'Dr. Luis Vega', 'Dra. Sofía Torres', 'Dr. Jorge Ramírez'];
        $specialties = ['Medicina General', 'Pediatría', 'Cardiología', 'Dermatología', 'Medicina Interna', 'Ginecología y Obstetricia'];
        $medications = ['Paracetamol 500 mg', 'Amoxicilina 500 mg', 'Ibuprofeno 400 mg', 'Omeprazol 20 mg', 'Losartán 50 mg', 'Metformina 850 mg'];
        $cie10 = [
            ['J00', 'Rinofaringitis aguda (resfriado común)'],
            ['I10', 'Hipertensión esencial (primaria)'],
            ['E11', 'Diabetes mellitus tipo 2'],
            ['K29', 'Gastritis y duodenitis'],
            ['M54', 'Dorsalgia'],
            ['N39', 'Infección de vías urinarias'],
        ];
        $apptStatuses = ['Programada', 'Confirmada', 'En sala', 'Atendida', 'Cancelada'];
        $triageLevels = [
            'Nivel I - Resucitación',
            'Nivel II - Emergencia',
            'Nivel III - Urgencia',
            'Nivel IV - Menos urgente',
            'Nivel V - No urgente',
        ];
        $paymentMethods = ['Efectivo', 'Tarjeta débito/crédito', 'Transferencia bancaria', 'Cheque', 'Billetera digital'];

        $io->title(sprintf('Generando %d registros de muestra por módulo (lote %s)...', $count, $tag));

        if (!$submodulesOnly) {
        // 1. Pacientes
        $patientIds = [];
        for ($i = 1; $i <= $count; ++$i) {
            $patient = (new Patient())
                ->setDocumentType('Cédula')
                ->setDocumentNumber(sprintf('17%08d', random_int(10000000, 99999999)))
                ->setFirstName($firstNames[array_rand($firstNames)])
                ->setLastName($lastNames[array_rand($lastNames)].' '.$lastNames[array_rand($lastNames)])
                ->setBirthDate(new \DateTimeImmutable(sprintf('%d-%02d-%02d', random_int(1955, 2015), random_int(1, 12), random_int(1, 28))))
                ->setGender($i % 2 === 0 ? 'Femenino' : 'Masculino')
                ->setPhone(sprintf('09%08d', random_int(10000000, 99999999)))
                ->setNhc(sprintf('NHC-%s-%04d', $tag, $i))
                ->setIsActive(true);
            $this->em->persist($patient);

            if ($i % self::BATCH_SIZE === 0 || $i === $count) {
                $this->em->flush();
                $this->em->clear();
            }
        }
        $patientIds = array_column(
            $this->em->createQuery('SELECT p.id FROM App\Entity\Patient p ORDER BY p.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        $io->text(sprintf('✓ Pacientes: %d', $count));

        // 2. Agenda y Citas
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $appt = (new Appointment())
                ->setPatient($patientRef)
                ->setDoctorName($doctors[array_rand($doctors)])
                ->setSpecialty($specialties[array_rand($specialties)])
                ->setRoom(sprintf('Consultorio %d', random_int(101, 112)))
                ->setScheduledAt(new \DateTimeImmutable(sprintf('-%d hours', random_int(1, 720))))
                ->setDurationMinutes(30)
                ->setStatus($apptStatuses[array_rand($apptStatuses)])
                ->setReason('Control médico ambulatorio');
            $this->em->persist($appt);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Citas: %d', $count));

        // 3. HCE (SOAP + Diagnósticos CIE-10)
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $signed = $i % 3 !== 0;
            $soap = (new SoapNote())
                ->setPatient($patientRef)
                ->setDoctorName($doctors[array_rand($doctors)])
                ->setSubjective('Paciente refiere evolución favorable en consulta externa.')
                ->setObjective('Signos vitales estables, examen físico sin hallazgos agudos.')
                ->setAssessment('Cuadro clínico estable en seguimiento.')
                ->setPlan('Continuar indicaciones médicas y control en 15 días.')
                ->setIsSigned($signed);
            if ($signed) {
                $soap->setSignedBy($doctors[array_rand($doctors)])->setSignedAt(new \DateTimeImmutable());
            }
            $this->em->persist($soap);

            $cie = $cie10[array_rand($cie10)];
            $diag = (new ClinicalDiagnosis())
                ->setPatient($patientRef)
                ->setCodeSystem('CIE-10')
                ->setCode($cie[0])
                ->setDescription($cie[1])
                ->setDiagnosisType('Confirmado')
                ->setIsPrimary(true);
            $this->em->persist($diag);

            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ HCE (Notas SOAP y Diagnósticos): %d', $count));

        // 4. Enfermería (Signos vitales)
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $vital = (new VitalSign())
                ->setPatient($patientRef)
                ->setTriageLevel($triageLevels[array_rand($triageLevels)])
                ->setTemperature(round(36.0 + (random_int(0, 25) / 10), 1))
                ->setSystolicBp(random_int(105, 145))
                ->setDiastolicBp(random_int(65, 95))
                ->setHeartRate(random_int(62, 102))
                ->setRespiratoryRate(random_int(14, 22))
                ->setSpo2(random_int(94, 99))
                ->setRecordedBy('Lic. Ana Gómez');
            $this->em->persist($vital);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Signos vitales: %d', $count));

        // 5. Recetas (e-Rx)
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $rx = (new Prescription())
                ->setPrescriptionCode(sprintf('RX-%s-%04d', $tag, $i))
                ->setPatient($patientRef)
                ->setDoctorName($doctors[array_rand($doctors)])
                ->setMedication($medications[array_rand($medications)])
                ->setDosage('1 tableta')
                ->setFrequency('Cada 8 horas')
                ->setDurationDays(random_int(5, 14))
                ->setValidationStatus($i % 5 === 0 ? 'Pendiente' : 'Validada');
            $this->em->persist($rx);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Recetas (e-Rx): %d', $count));

        // 6. Laboratorio e Imágenes
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $lab = (new LabOrder())
                ->setOrderCode(sprintf('LAB-%s-%04d', $tag, $i))
                ->setPatient($patientRef)
                ->setCategory($i % 4 === 0 ? 'Imagenología / Rayos X' : 'Laboratorio clínico')
                ->setExamName($i % 4 === 0 ? 'Radiografía de tórax PA' : 'Biometría hemática completa')
                ->setPriority($i % 10 === 0 ? 'STAT' : 'Rutina')
                ->setRequestedBy($doctors[array_rand($doctors)])
                ->setStatus($i % 2 === 0 ? 'Completada' : 'Solicitada');
            $this->em->persist($lab);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Laboratorio e Imágenes: %d', $count));

        // 7. Facturación y Caja (Tarifarios, Cobros, Cierres)
        for ($i = 1; $i <= $count; ++$i) {
            $tariff = (new BillingTariff())
                ->setCode(sprintf('TAR-%s-%04d', $tag, $i))
                ->setName(sprintf('Servicio clínico #%d', $i))
                ->setCategory('Consulta')
                ->setBasePrice((float) random_int(20, 120))
                ->setTaxRate(0.0);
            $this->em->persist($tariff);

            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $payment = (new BillingPayment())
                ->setReceiptNumber(sprintf('COB-%s-%04d', $tag, $i))
                ->setPatient($patientRef)
                ->setConcept('Consulta médica ambulatoria')
                ->setTotalAmount((float) random_int(25, 150))
                ->setCopayAmount((float) random_int(0, 20))
                ->setPaymentMethod($paymentMethods[array_rand($paymentMethods)])
                ->setCashierName('Caja Principal');
            $this->em->persist($payment);

            $close = (new CashRegisterClose())
                ->setCloseCode(sprintf('CAJ-%s-%04d', $tag, $i))
                ->setShift('Diario')
                ->setOpeningAmount(50.0)
                ->setCashTotal(200.0)
                ->setCardTotal(150.0)
                ->setTransferTotal(100.0)
                ->setDeclaredAmount(500.0)
                ->setClosedBy('Caja Principal');
            $this->em->persist($close);

            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Facturación y Caja: %d', $count));

        // 8. Seguros y Convenios
        $planIds = [];
        for ($i = 1; $i <= $count; ++$i) {
            $plan = (new InsurancePlan())
                ->setCode(sprintf('SEG-%s-%04d', $tag, $i))
                ->setInsurerName($i % 2 === 0 ? 'Salud S.A.' : 'Ecuasanitas')
                ->setPlanName(sprintf('Plan Convenio %d', $i))
                ->setCoveragePercent(80.0)
                ->setCopayFixed(10.0);
            $this->em->persist($plan);
            $this->flushBatch($i, $count);
        }
        $planIds = array_column(
            $this->em->createQuery('SELECT pl.id FROM App\Entity\InsurancePlan pl ORDER BY pl.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        for ($i = 1; $i <= $count; ++$i) {
            $auth = (new InsuranceAuthorization())
                ->setAuthCode(sprintf('AUT-%s-%04d', $tag, $i))
                ->setPatient($this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]))
                ->setPlan($this->em->getReference(InsurancePlan::class, $planIds[array_rand($planIds)]))
                ->setProcedureName('Procedimiento ambulatorio')
                ->setRequestedAmount(120.0)
                ->setApprovedAmount(100.0)
                ->setStatus('Aprobada')
                ->setRequestedBy('Coordinación Seguros');
            $this->em->persist($auth);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Seguros y Convenios: %d', $count));

        // 9. Farmacia e Inventarios
        for ($i = 1; $i <= $count; ++$i) {
            $item = (new PharmacyItem())
                ->setCode(sprintf('MED-%s-%04d', $tag, $i))
                ->setName($medications[array_rand($medications)].' #'.$i)
                ->setCategory('Medicamento')
                ->setPresentation('Caja x 20 unidades')
                ->setUnitPrice((float) random_int(5, 45))
                ->setMinStock(10)
                ->setCurrentStock(random_int(5, 80));
            $this->em->persist($item);
            $this->flushBatch($i, $count);
        }
        $itemIds = array_column(
            $this->em->createQuery('SELECT it.id FROM App\Entity\PharmacyItem it ORDER BY it.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        for ($i = 1; $i <= $count; ++$i) {
            $mov = (new PharmacyMovement())
                ->setMovementType($i % 2 === 0 ? 'Dispensación' : 'Compra / Ingreso')
                ->setItem($this->em->getReference(PharmacyItem::class, $itemIds[array_rand($itemIds)]))
                ->setPatient($i % 2 === 0 ? $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]) : null)
                ->setSupplierName($i % 2 !== 0 ? 'Droguería Nacional S.A.' : null)
                ->setQuantity(random_int(1, 10))
                ->setPerformedBy('Farmacia Central');
            $this->em->persist($mov);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Farmacia e Inventarios: %d', $count));

        // 10. Configuración y Auditoría
        for ($i = 1; $i <= $count; ++$i) {
            $loc = (new ClinicLocation())
                ->setCode(sprintf('SED-%s-%04d', $tag, $i))
                ->setName('Sede Principal')
                ->setOfficeName(sprintf('Consultorio %d', $i));
            $this->em->persist($loc);

            $doc = (new DoctorProfile())
                ->setFullName($doctors[array_rand($doctors)].' #'.$i)
                ->setSpecialty($specialties[array_rand($specialties)])
                ->setLicenseNumber(sprintf('MSP-%05d', $i));
            $this->em->persist($doc);

            $cat = (new ClinicalCatalogItem())
                ->setCatalogType('CIE-10')
                ->setCode(sprintf('C%03d', $i % 999))
                ->setName(sprintf('Ítem clínico de referencia #%d', $i));
            $this->em->persist($cat);

            $audit = new AuditLog(
                'demo@sanuvela.local',
                'Usuario Demo',
                $i % 3 === 0 ? 'ACCESS_HCE' : 'CREATE',
                'Sistema',
                sprintf('Registro de auditoría de muestra #%d', $i),
            );
            $this->em->persist($audit);

            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Configuración y Auditoría: %d', $count));
        }

        // Submódulos secundarios (usan IDs existentes de Pacientes, Citas, Planes e Items)
        $patientIds = array_column(
            $this->em->createQuery('SELECT p.id FROM App\Entity\Patient p ORDER BY p.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        $appointmentIds = array_column(
            $this->em->createQuery('SELECT a.id FROM App\Entity\Appointment a ORDER BY a.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        $planIds = array_column(
            $this->em->createQuery('SELECT pl.id FROM App\Entity\InsurancePlan pl ORDER BY pl.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        $itemIds = array_column(
            $this->em->createQuery('SELECT it.id FROM App\Entity\PharmacyItem it ORDER BY it.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );

        // Admisión: Consentimientos y Seguros de paciente
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $consent = (new PatientConsent())
                ->setPatient($patientRef)
                ->setTitle('Consentimiento informado de atención ambulatoria')
                ->setConsentType('Atención médica')
                ->setSignedBy('Paciente / Representante')
                ->setSignedAt(new \DateTimeImmutable())
                ->setStatus('Vigente');
            $this->em->persist($consent);

            $patIns = (new PatientInsurance())
                ->setPatient($patientRef)
                ->setInsurerName($i % 2 === 0 ? 'Salud S.A.' : 'Ecuasanitas')
                ->setPlanName('Plan Corporativo')
                ->setPolicyNumber(sprintf('POL-%s-%04d', $tag, $i))
                ->setCoveragePercent(80)
                ->setIsPrimary(true)
                ->setIsActive(true);
            $this->em->persist($patIns);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Admisión (Consentimientos y Seguros): %d', $count));

        // Agenda: Horarios, Lista de espera y Recordatorios
        for ($i = 1; $i <= $count; ++$i) {
            $block = (new ScheduleBlock())
                ->setDoctorName($doctors[array_rand($doctors)])
                ->setSpecialty($specialties[array_rand($specialties)])
                ->setBlockType($i % 3 === 0 ? 'Bloqueo' : 'Horario regular')
                ->setBlockDate(new \DateTimeImmutable(sprintf('+%d days', random_int(1, 30))))
                ->setStartTime('08:00')
                ->setEndTime('13:00')
                ->setReason('Consulta externa');
            $this->em->persist($block);

            $wait = (new WaitlistEntry())
                ->setPatient($this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]))
                ->setSpecialty($specialties[array_rand($specialties)])
                ->setPreferredDoctor($doctors[array_rand($doctors)])
                ->setPriority($i % 4 === 0 ? 'Alta' : 'Media')
                ->setStatus('En espera');
            $this->em->persist($wait);

            if (!empty($appointmentIds)) {
                $rem = (new AppointmentReminder())
                    ->setAppointment($this->em->getReference(Appointment::class, $appointmentIds[array_rand($appointmentIds)]))
                    ->setChannel($i % 2 === 0 ? 'WhatsApp' : 'Correo')
                    ->setScheduledFor(new \DateTimeImmutable('+1 day'))
                    ->setStatus('Enviado')
                    ->setMessage('Recordatorio de cita médica en Sanuvela.');
                $this->em->persist($rem);
            }
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Agenda (Horarios, Lista de espera, Recordatorios): %d', $count));

        // HCE: Anamnesis, Antecedentes, Alergias, Plantillas
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $anam = (new ClinicalAnamnesis())
                ->setPatient($patientRef)
                ->setDoctorName($doctors[array_rand($doctors)])
                ->setChiefComplaint('Control clínico general')
                ->setCurrentIllness('Paciente acude a valoración médica ambulatoria sin signos de alarma.')
                ->setIsSigned($i % 2 === 0);
            $this->em->persist($anam);

            $hist = (new ClinicalHistoryItem())
                ->setPatient($patientRef)
                ->setCategory($i % 2 === 0 ? 'Patológicos' : 'Familiares')
                ->setTitle($i % 2 === 0 ? 'Hipertensión arterial controlada' : 'Diabetes mellitus en familiar')
                ->setDetails('En seguimiento periódico.');
            $this->em->persist($hist);

            $allergy = (new PatientAllergy())
                ->setPatient($patientRef)
                ->setAllergen($i % 2 === 0 ? 'Penicilina' : 'AINEs')
                ->setSeverity('Moderada')
                ->setReaction('Urticaria')
                ->setIsActive(true);
            $this->em->persist($allergy);

            $tpl = (new ClinicalTemplate())
                ->setName(sprintf('Plantilla clínica #%d', $i))
                ->setSpecialty($specialties[array_rand($specialties)])
                ->setCategory('SOAP')
                ->setContent('Subjetivo / Objetivo / Análisis / Plan');
            $this->em->persist($tpl);

            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ HCE (Anamnesis, Antecedentes, Alergias, Plantillas): %d', $count));

        // Enfermería: Escalas, Evolución, MAR, Balance hídrico
        for ($i = 1; $i <= $count; ++$i) {
            $patientRef = $this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]);
            $scale = (new ClinicalScale())
                ->setPatient($patientRef)
                ->setScaleName('Escala de Coma de Glasgow')
                ->setScore(15)
                ->setInterpretation('Sin deterioro neurológico')
                ->setRecordedBy('Lic. Ana Gómez');
            $this->em->persist($scale);

            $evol = (new NursingEvolution())
                ->setPatient($patientRef)
                ->setShift('Mañana')
                ->setPatientCondition('Estable')
                ->setInterventions('Control de signos vitales y verificación de confort.')
                ->setRecordedBy('Lic. Ana Gómez');
            $this->em->persist($evol);

            $mar = (new MedicationAdministration())
                ->setPatient($patientRef)
                ->setMedicationName($medications[array_rand($medications)])
                ->setDose('1 dosis')
                ->setRoute('Oral')
                ->setStatus('Administrada')
                ->setAdministeredBy('Lic. Ana Gómez');
            $this->em->persist($mar);

            $fluid = (new FluidBalance())
                ->setPatient($patientRef)
                ->setShift('Mañana')
                ->setIntakeOralMl(1200)
                ->setIntakeIvMl(0)
                ->setOutputUrineMl(1000)
                ->setOutputOtherMl(0)
                ->setRecordedBy('Lic. Ana Gómez');
            $this->em->persist($fluid);

            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Enfermería (Escalas, Evolución, MAR, Balance): %d', $count));

        // Facturación: Facturas electrónicas, Medios de pago, Notas de crédito
        $invoiceIds = [];
        for ($i = 1; $i <= $count; ++$i) {
            $inv = (new ElectronicInvoice())
                ->setInvoiceNumber(sprintf('001-%s-%06d', $tag, $i))
                ->setPatient($this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]))
                ->setCustomerName('Consumidor Final')
                ->setCustomerDocument('9999999999999')
                ->setSubtotal(50.0)
                ->setTaxAmount(0.0)
                ->setTotal(50.0)
                ->setAuthStatus('Autorizada')
                ->setAuthorizationKey(strtoupper(bin2hex(random_bytes(16))));
            $this->em->persist($inv);

            $pm = (new PaymentMethodConfig())
                ->setName(sprintf('Medio %s #%d', $paymentMethods[array_rand($paymentMethods)], $i))
                ->setMethodType('Efectivo')
                ->setCommissionPercent(0.0);
            $this->em->persist($pm);

            $this->flushBatch($i, $count);
        }
        $invoiceIds = array_column(
            $this->em->createQuery('SELECT e.id FROM App\Entity\ElectronicInvoice e ORDER BY e.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        for ($i = 1; $i <= $count; ++$i) {
            $cn = (new CreditNote())
                ->setCreditNoteNumber(sprintf('NC-%s-%04d', $tag, $i))
                ->setInvoice($this->em->getReference(ElectronicInvoice::class, $invoiceIds[array_rand($invoiceIds)]))
                ->setReason('Ajuste de facturación')
                ->setAmount(10.0)
                ->setIssuedBy('Caja Principal');
            $this->em->persist($cn);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Facturación (Facturas, Medios de pago, Notas crédito): %d', $count));

        // Seguros: Elegibilidad, Liquidaciones, Glosas + Farmacia: Lotes
        for ($i = 1; $i <= $count; ++$i) {
            $elig = (new InsuranceEligibility())
                ->setPatient($this->em->getReference(Patient::class, $patientIds[array_rand($patientIds)]))
                ->setPlan($this->em->getReference(InsurancePlan::class, $planIds[array_rand($planIds)]))
                ->setPolicyNumber(sprintf('POL-%s-%04d', $tag, $i))
                ->setStatus('Vigente')
                ->setVerifiedBy('Recepción');
            $this->em->persist($elig);

            $settle = (new InsuranceSettlement())
                ->setSettlementCode(sprintf('LIQ-%s-%04d', $tag, $i))
                ->setPlan($this->em->getReference(InsurancePlan::class, $planIds[array_rand($planIds)]))
                ->setPeriodLabel('Diciembre 2026')
                ->setClaimCount(5)
                ->setBilledAmount(500.0)
                ->setApprovedAmount(450.0)
                ->setStatus('Enviada')
                ->setCreatedBy('Facturación');
            $this->em->persist($settle);

            $batch = (new PharmacyBatch())
                ->setItem($this->em->getReference(PharmacyItem::class, $itemIds[array_rand($itemIds)]))
                ->setBatchNumber(sprintf('LOT-%s-%04d', $tag, $i))
                ->setExpiryDate(new \DateTimeImmutable(sprintf('+%d days', random_int(15, 365))))
                ->setQuantity(25)
                ->setSupplier('Droguería Nacional S.A.');
            $this->em->persist($batch);

            $this->flushBatch($i, $count);
        }
        $settlementIds = array_column(
            $this->em->createQuery('SELECT s.id FROM App\Entity\InsuranceSettlement s ORDER BY s.id DESC')->setMaxResults($count)->getArrayResult(),
            'id'
        );
        for ($i = 1; $i <= $count; ++$i) {
            $glosa = (new InsuranceGlosa())
                ->setGlosaCode(sprintf('GLO-%s-%04d', $tag, $i))
                ->setSettlement($this->em->getReference(InsuranceSettlement::class, $settlementIds[array_rand($settlementIds)]))
                ->setReason('Revisión de soporte clínico')
                ->setObjectedAmount(25.0)
                ->setAcceptedAmount(0.0)
                ->setStatus('Pendiente')
                ->setCreatedBy('Cartera');
            $this->em->persist($glosa);
            $this->flushBatch($i, $count);
        }
        $io->text(sprintf('✓ Seguros (Elegibilidad, Liquidaciones, Glosas) y Farmacia (Lotes): %d', $count));

        // RBAC: Perfiles base si no existen
        $defaultRoles = [
            ['ROLE_ADMIN', 'Administrador', 'Acceso total al sistema', ['admision', 'agenda', 'hce', 'recetas', 'enfermeria', 'facturacion', 'usuarios', 'auditoria', 'configuracion']],
            ['ROLE_MEDICO', 'Médico Tratante', 'Acceso clínico completo', ['admision', 'agenda', 'hce', 'recetas']],
            ['ROLE_ENFERMERIA', 'Enfermería', 'Triaje, signos vitales y cuidados', ['admision', 'agenda', 'enfermeria', 'hce']],
            ['ROLE_RECEPCION', 'Recepción / Admisión', 'Gestión de pacientes y citas', ['admision', 'agenda']],
            ['ROLE_CAJA', 'Caja y Facturación', 'Cobros, tarifarios y cierre de caja', ['facturacion']],
        ];
        foreach ($defaultRoles as [$code, $name, $desc, $perms]) {
            $exists = $this->em->getRepository(RoleProfile::class)->findOneBy(['code' => $code]);
            if ($exists === null) {
                $this->em->persist((new RoleProfile())->setCode($code)->setName($name)->setDescription($desc)->setPermissions($perms));
            }
        }
        $this->em->flush();

        $io->success(sprintf('Se insertaron %d registros de muestra por módulo correctamente.', $count));

        return Command::SUCCESS;
    }

    private function flushBatch(int $index, int $total): void
    {
        if ($index % self::BATCH_SIZE === 0 || $index === $total) {
            $this->em->flush();
            $this->em->clear();
        }
    }
}
