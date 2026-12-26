<?php

namespace App\Tests\Controller;

use App\Entity\AuditLog;
use App\Entity\BillingPayment;
use App\Entity\CashRegisterClose;
use App\Entity\ClinicalAttachment;
use App\Entity\Patient;
use App\Entity\PatientAllergy;
use App\Entity\Prescription;
use App\Entity\SoapNote;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MvpPostFlowsTest extends WebTestCase
{
    public function testAttachmentDownloadRequiresAuthentication(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $projectDir = static::getContainer()->getParameter('kernel.project_dir');

        $patient = $this->createTempPatient($em);
        $doctor = $this->createTempUser($em, ['ROLE_MEDICO']);
        $cashier = $this->createTempUser($em, ['ROLE_CAJA']);

        $uploadDir = $projectDir.'/var/uploads/hce';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $filename = 'test_'.bin2hex(random_bytes(4)).'.txt';
        $fullPath = $uploadDir.'/'.$filename;
        file_put_contents($fullPath, 'Contenido clinico privado');

        $attachment = (new ClinicalAttachment())
            ->setPatient($patient)
            ->setTitle('Informe de prueba')
            ->setCategory('Laboratorio')
            ->setFilePath('var/uploads/hce/'.$filename);
        $em->persist($attachment);
        $em->flush();

        try {
            $client->request('GET', sprintf('/hce/adjuntos/%d/descargar', $attachment->getId()));
            self::assertResponseRedirects('/iniciar-sesion');

            // Rol administrativo/caja no debe poder descargar ni listar adjuntos clínicos (403) y no debe generar ACCESS_HCE
            $client->loginUser($cashier);
            $client->request('GET', '/hce/adjuntos');
            self::assertResponseStatusCodeSame(403);

            $client->request('GET', sprintf('/hce/adjuntos/%d/descargar', $attachment->getId()));
            self::assertResponseStatusCodeSame(403);

            $deniedLogs = $em->getRepository(AuditLog::class)->findBy([
                'actorEmail' => $cashier->getEmail(),
                'action' => 'ACCESS_HCE',
            ]);
            self::assertCount(0, $deniedLogs);

            // Rol clínico sí puede descargar (200), genera ACCESS_HCE, y recibe 404 ante ID inexistente sin log falso
            $client->loginUser($doctor);
            $client->request('GET', sprintf('/hce/adjuntos/%d/descargar', $attachment->getId()));
            self::assertResponseIsSuccessful();

            $allowedLogs = $em->getRepository(AuditLog::class)->findBy([
                'actorEmail' => $doctor->getEmail(),
                'action' => 'ACCESS_HCE',
                'entityId' => (string) $attachment->getId(),
            ]);
            self::assertCount(1, $allowedLogs);

            $client->request('GET', '/hce/adjuntos/999999/descargar');
            self::assertResponseStatusCodeSame(404);

            $allDoctorLogs = $em->getRepository(AuditLog::class)->findBy([
                'actorEmail' => $doctor->getEmail(),
                'action' => 'ACCESS_HCE',
            ]);
            self::assertCount(1, $allDoctorLogs);
        } finally {
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
            $this->removeEntity($em, ClinicalAttachment::class, $attachment->getId());
            $this->removeEntity($em, Patient::class, $patient->getId());
            $this->removeEntity($em, User::class, $doctor->getId());
            $this->removeEntity($em, User::class, $cashier->getId());
        }
    }

    public function testHceSignoffLocksRecordOnPost(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $doctor = $this->createTempUser($em, ['ROLE_MEDICO']);
        $patient = $this->createTempPatient($em);

        $soap = (new SoapNote())
            ->setPatient($patient)
            ->setDoctorName('Dr. Prueba HCE')
            ->setSubjective('Dolor de garganta')
            ->setObjective('Orofaringe hiperémica')
            ->setAssessment('Faringitis aguda')
            ->setPlan('Hidratación y control');
        $em->persist($soap);
        $em->flush();

        try {
            $client->loginUser($doctor);
            $crawler = $client->request('GET', '/hce/cierre');
            self::assertResponseIsSuccessful();

            $tokenInput = $crawler->filter(sprintf('form input[name="id"][value="%d"]', $soap->getId()))
                ->closest('form')
                ->filter('input[name="_token"]');
            $csrfToken = $tokenInput->attr('value');

            $client->request('POST', '/hce/cierre/firmar', [
                'type' => 'soap',
                'id' => $soap->getId(),
                '_token' => $csrfToken,
            ]);
            self::assertResponseRedirects('/hce/cierre');

            $em->clear();
            $reloadedSoap = $em->find(SoapNote::class, $soap->getId());
            self::assertNotNull($reloadedSoap);
            self::assertTrue($reloadedSoap->isSigned());
            $firstSignedAt = $reloadedSoap->getSignedAt();
            self::assertNotNull($firstSignedAt);

            // Reintentar firmar un registro ya cerrado no debe sobrescribir la firma
            $client->request('POST', '/hce/cierre/firmar', [
                'type' => 'soap',
                'id' => $soap->getId(),
                '_token' => $csrfToken,
            ]);
            self::assertResponseRedirects('/hce/cierre');

            $em->clear();
            $afterSecondAttempt = $em->find(SoapNote::class, $soap->getId());
            self::assertSame($firstSignedAt->getTimestamp(), $afterSecondAttempt?->getSignedAt()?->getTimestamp());
        } finally {
            $this->removeEntity($em, SoapNote::class, $soap->getId());
            $this->removeEntity($em, Patient::class, $patient->getId());
            $this->removeEntity($em, User::class, $doctor->getId());
        }
    }

    public function testPrescriptionPostWithActivePatientAllergyShowsAlertInValidation(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $doctor = $this->createTempUser($em, ['ROLE_MEDICO']);
        $patient = $this->createTempPatient($em);

        $allergy = (new PatientAllergy())
            ->setPatient($patient)
            ->setAllergen('Penicilina')
            ->setSeverity('Severa')
            ->setReaction('Anafilaxia')
            ->setIsActive(true);
        $em->persist($allergy);
        $em->flush();

        $createdRxId = null;

        try {
            $client->loginUser($doctor);
            $crawler = $client->request('GET', '/recetas/nueva');
            self::assertResponseIsSuccessful();

            $form = $crawler->selectButton('Guardar')->form([
                'prescription[patient]' => (string) $patient->getId(),
                'prescription[doctorName]' => 'Dra. Prueba Alergia',
                'prescription[medication]' => 'Amoxicilina 500 mg',
                'prescription[dosage]' => '1 cápsula',
                'prescription[frequency]' => 'Cada 8 horas',
                'prescription[durationDays]' => '7',
            ]);

            $client->submit($form);
            self::assertResponseRedirects('/recetas');

            $rx = $em->getRepository(Prescription::class)->findOneBy(
                ['patient' => $patient, 'medication' => 'Amoxicilina 500 mg'],
                ['id' => 'DESC']
            );
            self::assertNotNull($rx);
            $createdRxId = $rx->getId();

            $client->request('GET', '/recetas/validacion');
            self::assertResponseIsSuccessful();
            self::assertSelectorTextContains('body', 'Penicilina');
        } finally {
            if ($createdRxId !== null) {
                $this->removeEntity($em, Prescription::class, $createdRxId);
            }
            $this->removeEntity($em, PatientAllergy::class, $allergy->getId());
            $this->removeEntity($em, Patient::class, $patient->getId());
            $this->removeEntity($em, User::class, $doctor->getId());
        }
    }

    public function testBillingPaymentAndCashClosePostFlow(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $cashier = $this->createTempUser($em, ['ROLE_CAJA']);
        $patient = $this->createTempPatient($em);

        $paymentId = null;
        $closeId = null;
        $uniqueConcept = 'Consulta prueba '.bin2hex(random_bytes(4));
        $uniqueNote = 'Arqueo prueba '.bin2hex(random_bytes(4));

        try {
            $client->loginUser($cashier);

            // 1. Cobro POST
            $crawler = $client->request('GET', '/facturacion/cobros/nuevo');
            self::assertResponseIsSuccessful();

            $paymentForm = $crawler->selectButton('Guardar')->form([
                'billing_payment[patient]' => (string) $patient->getId(),
                'billing_payment[concept]' => $uniqueConcept,
                'billing_payment[totalAmount]' => '45.00',
                'billing_payment[copayAmount]' => '10.00',
                'billing_payment[paymentMethod]' => 'Efectivo',
                'billing_payment[cashierName]' => 'Cajero Prueba',
            ]);
            $client->submit($paymentForm);
            self::assertResponseRedirects('/facturacion/cobros');

            $payment = $em->getRepository(BillingPayment::class)->findOneBy(['concept' => $uniqueConcept]);
            self::assertNotNull($payment);
            $paymentId = $payment->getId();

            // Verificar ticket térmico 58mm y 80mm
            $client->request('GET', sprintf('/facturacion/cobros/%d/ticket?width=58', $paymentId));
            self::assertResponseIsSuccessful();
            $client->request('GET', sprintf('/facturacion/cobros/%d/ticket?width=80', $paymentId));
            self::assertResponseIsSuccessful();

            // 2. Cierre de caja POST
            $crawlerClose = $client->request('GET', '/facturacion/cierre-caja/nuevo');
            self::assertResponseIsSuccessful();

            $closeForm = $crawlerClose->selectButton('Guardar')->form([
                'cash_register_close[shift]' => 'Diario',
                'cash_register_close[openingAmount]' => '50.00',
                'cash_register_close[cashTotal]' => '45.00',
                'cash_register_close[cardTotal]' => '0.00',
                'cash_register_close[transferTotal]' => '0.00',
                'cash_register_close[declaredAmount]' => '95.00',
                'cash_register_close[closedBy]' => 'Cajero Prueba',
                'cash_register_close[notes]' => $uniqueNote,
            ]);
            $client->submit($closeForm);
            self::assertResponseRedirects('/facturacion/cierre-caja');

            $close = $em->getRepository(CashRegisterClose::class)->findOneBy(['notes' => $uniqueNote]);
            self::assertNotNull($close);
            $closeId = $close->getId();
            self::assertSame(0.0, $close->getDifferenceAmount());
        } finally {
            if ($closeId !== null) {
                $this->removeEntity($em, CashRegisterClose::class, $closeId);
            }
            if ($paymentId !== null) {
                $this->removeEntity($em, BillingPayment::class, $paymentId);
            }
            $this->removeEntity($em, Patient::class, $patient->getId());
            $this->removeEntity($em, User::class, $cashier->getId());
        }
    }

    /**
     * @param list<string> $roles
     */
    private function createTempUser(EntityManagerInterface $em, array $roles): User
    {
        $user = (new User())
            ->setEmail(sprintf('test_%s@clinica.local', bin2hex(random_bytes(5))))
            ->setFullName('Usuario Prueba MVP')
            ->setRoles($roles)
            ->setPassword('$2y$13$dummyhashedpasswordfortestingonly123456789012345678901')
            ->setIsActive(true);

        $em->persist($user);
        $em->flush();

        return $user;
    }

    private function createTempPatient(EntityManagerInterface $em): Patient
    {
        $doc = (string) random_int(1000000000, 1999999999);
        $patient = (new Patient())
            ->setDocumentType('Cédula')
            ->setDocumentNumber($doc)
            ->setFirstName('Paciente')
            ->setLastName('Prueba')
            ->setBirthDate(new \DateTimeImmutable('1990-05-10'))
            ->setGender('Masculino')
            ->setNhc('NHC-T-'.bin2hex(random_bytes(3)))
            ->setIsActive(true);

        $em->persist($patient);
        $em->flush();

        return $patient;
    }

    private function removeEntity(EntityManagerInterface $em, string $class, ?int $id): void
    {
        if ($id === null) {
            return;
        }

        $entity = $em->find($class, $id);
        if ($entity !== null) {
            $em->remove($entity);
            $em->flush();
        }
    }
}
