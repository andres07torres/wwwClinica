<?php

namespace App\Controller;

use App\Entity\Prescription;
use App\Entity\User;
use App\Form\PrescriptionDigitalSignType;
use App\Form\PrescriptionType;
use App\Repository\PatientAllergyRepository;
use App\Repository\PrescriptionRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/recetas')]
#[IsGranted('ROLE_USER')]
final class PrescriptionController extends AbstractController
{
    #[Route('', name: 'app_rx_index', methods: ['GET'])]
    public function index(Request $request, PrescriptionRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('prescription/index.html.twig', [
            'prescriptions' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/nueva', name: 'app_rx_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        PrescriptionRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $rx = new Prescription();
        $form = $this->createForm(PrescriptionType::class, $rx);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $rx->setPrescriptionCode($repository->generateNextCode());
            $em->persist($rx);
            $em->flush();

            $this->addFlash('success', sprintf('Receta %s emitida correctamente.', $rx->getPrescriptionCode()));

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_rx_index'),
                ]);
            }

            return $this->redirectToRoute('app_rx_index');
        }

        if ($request->isXmlHttpRequest()) {
            $status = $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;

            return $this->render('prescription/partials/rx_form.html.twig', [
                'form' => $form,
                'formAction' => $this->generateUrl('app_rx_new'),
                'isModal' => true,
            ], new Response(status: $status));
        }

        return $this->render('prescription/form_page.html.twig', [
            'form' => $form,
            'formAction' => $this->generateUrl('app_rx_new'),
        ]);
    }

    #[Route('/validacion', name: 'app_rx_validation', methods: ['GET'])]
    public function validation(
        PrescriptionRepository $rxRepository,
        PatientAllergyRepository $allergyRepository,
    ): Response {
        $prescriptions = $rxRepository->search();
        $activeAllergies = $allergyRepository->findBy(['isActive' => true]);

        $allergiesByPatient = [];
        foreach ($activeAllergies as $allergy) {
            $patientId = $allergy->getPatient()?->getId();
            if ($patientId !== null) {
                $allergiesByPatient[$patientId][] = $allergy;
            }
        }

        return $this->render('prescription/validation.html.twig', [
            'prescriptions' => $prescriptions,
            'allergiesByPatient' => $allergiesByPatient,
        ]);
    }

    #[Route('/{id}/validar', name: 'app_rx_validate_action', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function validateAction(
        Prescription $rx,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        if (!$this->isCsrfTokenValid('validate_rx_'.$rx->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $status = (string) $request->request->get('status', 'Validada');
        if (!in_array($status, ['Validada', 'Observada'], true)) {
            $status = 'Validada';
        }

        $user = $this->getUser();
        $validator = $user instanceof User ? ($user->getFullName() ?: $user->getUserIdentifier()) : 'Profesional';

        $rx->setValidationStatus($status);
        $rx->setValidatedBy($validator);
        $rx->setValidatedAt(new \DateTimeImmutable());
        $em->flush();

        $this->addFlash('success', sprintf('Receta %s marcada como "%s".', $rx->getPrescriptionCode(), $status));

        return $this->redirectToRoute('app_rx_validation');
    }

    #[Route('/historial', name: 'app_rx_history', methods: ['GET'])]
    public function history(Request $request, PrescriptionRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('prescription/history.html.twig', [
            'prescriptions' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/renovaciones', name: 'app_rx_renewals', methods: ['GET'])]
    public function renewals(Request $request, PrescriptionRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('prescription/renewals.html.twig', [
            'prescriptions' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/renovar', name: 'app_rx_renew_action', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function renewAction(
        Prescription $source,
        Request $request,
        PrescriptionRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        if (!$this->isCsrfTokenValid('renew_rx_'.$source->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $renewed = (new Prescription())
            ->setPrescriptionCode($repository->generateNextCode())
            ->setPatient($source->getPatient())
            ->setDoctorName((string) $source->getDoctorName())
            ->setMedication((string) $source->getMedication())
            ->setDosage((string) $source->getDosage())
            ->setFrequency((string) $source->getFrequency())
            ->setDurationDays($source->getDurationDays())
            ->setInstructions($source->getInstructions())
            ->setRenewedFrom($source);

        $em->persist($renewed);
        $em->flush();

        $this->addFlash(
            'success',
            sprintf('Receta %s renovada como %s.', $source->getPrescriptionCode(), $renewed->getPrescriptionCode()),
        );

        return $this->redirectToRoute('app_rx_renewals');
    }

    #[Route('/pdf', name: 'app_rx_pdf_list', methods: ['GET'])]
    public function pdfList(Request $request, PrescriptionRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('prescription/pdf.html.twig', [
            'prescriptions' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/imprimir', name: 'app_rx_print', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function printView(Prescription $rx): Response
    {
        return $this->render('prescription/print.html.twig', [
            'rx' => $rx,
        ]);
    }

    #[Route('/{id}/firmar-p12', name: 'app_rx_sign_p12', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function signP12(
        Prescription $rx,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(PrescriptionDigitalSignType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $file */
            $file = $form->get('p12File')->getData();
            $password = (string) $form->get('p12Password')->getData();
            $p12Content = $file instanceof UploadedFile ? file_get_contents($file->getPathname()) : false;

            $certs = [];
            if ($p12Content === false || !openssl_pkcs12_read($p12Content, $certs, $password)) {
                $form->get('p12Password')->addError(new FormError('No se pudo abrir el certificado .p12. Verifique el archivo y la contraseña.'));
            } else {
                $certInfo = isset($certs['cert']) ? openssl_x509_parse($certs['cert']) : false;
                $signerCn = is_array($certInfo) && isset($certInfo['subject']['CN'])
                    ? (string) $certInfo['subject']['CN']
                    : (is_array($certInfo) && isset($certInfo['subject']['O']) ? (string) $certInfo['subject']['O'] : $rx->getDoctorName());

                $payload = sprintf(
                    '%s|%s|%s|%s|%s',
                    $rx->getPrescriptionCode(),
                    $rx->getPatient()?->getDocumentNumber() ?? '',
                    $rx->getMedication(),
                    $rx->getDosage(),
                    $rx->getPrescribedAt()->format('c'),
                );

                $signature = '';
                if (isset($certs['pkey']) && openssl_sign($payload, $signature, $certs['pkey'], OPENSSL_ALGO_SHA256)) {
                    $hash = hash('sha256', $signature);
                } else {
                    $hash = hash('sha256', $payload);
                }

                $rx->setIsDigitallySigned(true);
                $rx->setDigitalSignerCn($signerCn);
                $rx->setDigitalSignatureHash(strtoupper($hash));
                $rx->setDigitallySignedAt(new \DateTimeImmutable());
                $em->flush();

                $auditLogger->log(
                    'UPDATE',
                    'Recetas (e-Rx)',
                    sprintf('Firmó electrónicamente con .p12 la receta %s (%s).', $rx->getPrescriptionCode(), $signerCn),
                    'Prescription',
                    (string) $rx->getId(),
                );

                $this->addFlash('success', sprintf('Receta %s firmada electrónicamente por %s.', $rx->getPrescriptionCode(), $signerCn));

                if ($request->isXmlHttpRequest()) {
                    return $this->json([
                        'success' => true,
                        'redirect' => $this->generateUrl('app_rx_pdf_list'),
                    ]);
                }

                return $this->redirectToRoute('app_rx_pdf_list');
            }
        }

        if ($request->isXmlHttpRequest()) {
            $status = $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;

            return $this->render('prescription/partials/sign_p12_form.html.twig', [
                'form' => $form,
                'rx' => $rx,
                'formAction' => $this->generateUrl('app_rx_sign_p12', ['id' => $rx->getId()]),
                'isModal' => true,
            ], new Response(status: $status));
        }

        return $this->render('prescription/sign_p12_page.html.twig', [
            'form' => $form,
            'rx' => $rx,
            'formAction' => $this->generateUrl('app_rx_sign_p12', ['id' => $rx->getId()]),
        ]);
    }
}
