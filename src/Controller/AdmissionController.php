<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Entity\PatientConsent;
use App\Entity\PatientInsurance;
use App\Form\PatientConsentType;
use App\Form\PatientInsuranceType;
use App\Form\PatientNhcType;
use App\Form\PatientType;
use App\Repository\PatientConsentRepository;
use App\Repository\PatientInsuranceRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admision')]
#[IsGranted('ROLE_USER')]
final class AdmissionController extends AbstractController
{
    #[Route('/pacientes', name: 'app_admission_patients', methods: ['GET'])]
    public function patients(Request $request, PatientRepository $patientRepository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('admission/patients.html.twig', [
            'patients' => $patientRepository->searchActive($search),
            'search' => $search,
        ]);
    }

    #[Route('/pacientes/nuevo', name: 'app_admission_patient_new', methods: ['GET', 'POST'])]
    public function newPatient(
        Request $request,
        PatientRepository $patientRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $patient = new Patient();
        $form = $this->createForm(PatientType::class, $patient);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_patient_new');

        if ($form->isSubmitted() && $form->isValid()) {
            $patient->setNhc($patientRepository->generateNextNhc());
            $entityManager->persist($patient);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Paciente registrado con NHC %s.', $patient->getNhc()));

            return $this->respondFormSuccess($request, 'app_admission_patients');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/patient_form.html.twig',
            'admission/patient_form.html.twig',
            [
                'formAction' => $formAction,
                'isEdit' => false,
            ],
        );
    }

    #[Route('/pacientes/{id}/editar', name: 'app_admission_patient_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editPatient(
        Patient $patient,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(PatientType::class, $patient);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_patient_edit', ['id' => $patient->getId()]);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Ficha demográfica actualizada.');

            return $this->respondFormSuccess($request, 'app_admission_patients');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/patient_form.html.twig',
            'admission/patient_form.html.twig',
            [
                'formAction' => $formAction,
                'isEdit' => true,
                'patient' => $patient,
            ],
        );
    }

    #[Route('/duplicados', name: 'app_admission_duplicates', methods: ['GET'])]
    public function duplicates(PatientRepository $patientRepository): Response
    {
        $patients = $patientRepository->searchActive();

        $byDocument = [];
        foreach ($patients as $patient) {
            $docKey = mb_strtolower((string) $patient->getDocumentNumber());
            $byDocument[$docKey][] = $patient;
        }

        $duplicateGroups = array_values(array_filter(
            $byDocument,
            static fn (array $group): bool => count($group) > 1,
        ));

        return $this->render('admission/duplicates.html.twig', [
            'patients' => $patients,
            'duplicateGroups' => $duplicateGroups,
        ]);
    }

    #[Route('/duplicados/fusionar', name: 'app_admission_duplicates_merge', methods: ['GET', 'POST'])]
    public function mergeDuplicates(
        Request $request,
        PatientRepository $patientRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $patients = $patientRepository->searchActive();

        if ($request->isMethod('GET')) {
            return $this->render('admission/partials/merge_form.html.twig', [
                'patients' => $patients,
                'primaryId' => $request->query->getInt('primary'),
                'duplicateId' => $request->query->getInt('duplicate'),
                'error' => null,
            ]);
        }

        if (!$this->isCsrfTokenValid('merge_patients', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $primaryId = $request->request->getInt('primary_id');
        $duplicateId = $request->request->getInt('duplicate_id');

        $primary = $patientRepository->find($primaryId);
        $duplicate = $patientRepository->find($duplicateId);

        if (!$primary || !$duplicate || $primary === $duplicate || !$primary->isActive() || !$duplicate->isActive()) {
            $error = 'Seleccione dos fichas activas distintas para fusionar.';
            if ($request->isXmlHttpRequest()) {
                return $this->render('admission/partials/merge_form.html.twig', [
                    'patients' => $patients,
                    'primaryId' => $primaryId,
                    'duplicateId' => $duplicateId,
                    'error' => $error,
                ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
            }

            $this->addFlash('danger', $error);

            return $this->redirectToRoute('app_admission_duplicates');
        }

        foreach ($duplicate->getConsents() as $consent) {
            $consent->setPatient($primary);
        }
        foreach ($duplicate->getInsurances() as $insurance) {
            $insurance->setPatient($primary);
        }

        $duplicate->setIsActive(false);
        $duplicate->setMergedInto($primary);
        $entityManager->flush();

        $this->addFlash(
            'success',
            sprintf('Ficha %s fusionada en %s.', $duplicate->getFullName(), $primary->getFullName()),
        );

        return $this->respondFormSuccess($request, 'app_admission_duplicates');
    }

    #[Route('/consentimientos', name: 'app_admission_consents', methods: ['GET'])]
    public function consents(PatientConsentRepository $consentRepository): Response
    {
        return $this->render('admission/consents.html.twig', [
            'consents' => $consentRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/consentimientos/nuevo', name: 'app_admission_consent_new', methods: ['GET', 'POST'])]
    public function newConsent(Request $request, EntityManagerInterface $entityManager): Response
    {
        $consent = new PatientConsent();
        $form = $this->createForm(PatientConsentType::class, $consent);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_consent_new');

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($consent);
            $entityManager->flush();
            $this->addFlash('success', 'Consentimiento registrado correctamente.');

            return $this->respondFormSuccess($request, 'app_admission_consents');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/consent_form.html.twig',
            'admission/consent_form.html.twig',
            [
                'formAction' => $formAction,
                'isEdit' => false,
            ],
        );
    }

    #[Route('/consentimientos/{id}/estado', name: 'app_admission_consent_toggle', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggleConsent(
        PatientConsent $consent,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid('toggle_consent_'.$consent->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $consent->setStatus($consent->getStatus() === 'Vigente' ? 'Revocado' : 'Vigente');
        $entityManager->flush();
        $this->addFlash('success', 'Estado del consentimiento actualizado.');

        return $this->redirectToRoute('app_admission_consents');
    }

    #[Route('/seguros', name: 'app_admission_insurances', methods: ['GET'])]
    public function insurances(PatientInsuranceRepository $insuranceRepository): Response
    {
        return $this->render('admission/insurances.html.twig', [
            'insurances' => $insuranceRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/seguros/nuevo', name: 'app_admission_insurance_new', methods: ['GET', 'POST'])]
    public function newInsurance(Request $request, EntityManagerInterface $entityManager): Response
    {
        $insurance = new PatientInsurance();
        $form = $this->createForm(PatientInsuranceType::class, $insurance);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_insurance_new');

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($insurance);
            $entityManager->flush();
            $this->addFlash('success', 'Seguro o convenio registrado.');

            return $this->respondFormSuccess($request, 'app_admission_insurances');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/insurance_form.html.twig',
            'admission/insurance_form.html.twig',
            [
                'formAction' => $formAction,
                'isEdit' => false,
            ],
        );
    }

    #[Route('/seguros/{id}/editar', name: 'app_admission_insurance_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editInsurance(
        PatientInsurance $insurance,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(PatientInsuranceType::class, $insurance);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_insurance_edit', ['id' => $insurance->getId()]);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Seguro o convenio actualizado.');

            return $this->respondFormSuccess($request, 'app_admission_insurances');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/insurance_form.html.twig',
            'admission/insurance_form.html.twig',
            [
                'formAction' => $formAction,
                'isEdit' => true,
            ],
        );
    }

    #[Route('/nhc', name: 'app_admission_nhc', methods: ['GET'])]
    public function nhc(Request $request, PatientRepository $patientRepository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('admission/nhc.html.twig', [
            'patients' => $patientRepository->searchActive($search),
            'search' => $search,
        ]);
    }

    #[Route('/nhc/{id}/asignar', name: 'app_admission_nhc_assign', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function assignNhc(
        Patient $patient,
        Request $request,
        PatientRepository $patientRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$patient->getNhc()) {
            $patient->setNhc($patientRepository->generateNextNhc());
        }

        $form = $this->createForm(PatientNhcType::class, $patient);
        $form->handleRequest($request);
        $formAction = $this->generateUrl('app_admission_nhc_assign', ['id' => $patient->getId()]);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', sprintf('NHC %s asignado a %s.', $patient->getNhc(), $patient->getFullName()));

            return $this->respondFormSuccess($request, 'app_admission_nhc');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'admission/partials/nhc_form.html.twig',
            'admission/nhc_form.html.twig',
            [
                'formAction' => $formAction,
                'patient' => $patient,
            ],
        );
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
