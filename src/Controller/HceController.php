<?php

namespace App\Controller;

use App\Entity\ClinicalAnamnesis;
use App\Entity\ClinicalAttachment;
use App\Entity\ClinicalDiagnosis;
use App\Entity\ClinicalHistoryItem;
use App\Entity\ClinicalTemplate;
use App\Entity\PatientAllergy;
use App\Entity\SoapNote;
use App\Entity\User;
use App\Form\ClinicalAnamnesisType;
use App\Form\ClinicalAttachmentType;
use App\Form\ClinicalDiagnosisType;
use App\Form\ClinicalHistoryItemType;
use App\Form\ClinicalTemplateType;
use App\Form\PatientAllergyType;
use App\Form\SoapNoteType;
use App\Repository\ClinicalAnamnesisRepository;
use App\Repository\ClinicalAttachmentRepository;
use App\Repository\ClinicalDiagnosisRepository;
use App\Repository\ClinicalHistoryItemRepository;
use App\Repository\ClinicalTemplateRepository;
use App\Repository\PatientAllergyRepository;
use App\Repository\SoapNoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/hce')]
#[IsGranted('ROLE_USER')]
final class HceController extends AbstractController
{
    #[Route('/anamnesis', name: 'app_hce_anamnesis', methods: ['GET'])]
    public function anamnesis(ClinicalAnamnesisRepository $repository): Response
    {
        return $this->render('hce/anamnesis.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/anamnesis/nueva', name: 'app_hce_anamnesis_new', methods: ['GET', 'POST'])]
    public function newAnamnesis(Request $request, EntityManagerInterface $em): Response
    {
        $item = new ClinicalAnamnesis();
        $form = $this->createForm(ClinicalAnamnesisType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Anamnesis registrada correctamente.');

            return $this->respondFormSuccess($request, 'app_hce_anamnesis');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/anamnesis_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Nueva anamnesis',
                'formAction' => $this->generateUrl('app_hce_anamnesis_new'),
                'cancelRoute' => 'app_hce_anamnesis',
            ],
        );
    }

    #[Route('/antecedentes', name: 'app_hce_history', methods: ['GET'])]
    public function history(ClinicalHistoryItemRepository $repository): Response
    {
        return $this->render('hce/history.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/antecedentes/nuevo', name: 'app_hce_history_new', methods: ['GET', 'POST'])]
    public function newHistory(Request $request, EntityManagerInterface $em): Response
    {
        $item = new ClinicalHistoryItem();
        $form = $this->createForm(ClinicalHistoryItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Antecedente registrado.');

            return $this->respondFormSuccess($request, 'app_hce_history');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/history_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Registrar antecedente',
                'formAction' => $this->generateUrl('app_hce_history_new'),
                'cancelRoute' => 'app_hce_history',
            ],
        );
    }

    #[Route('/alergias', name: 'app_hce_allergies', methods: ['GET'])]
    public function allergies(PatientAllergyRepository $repository): Response
    {
        return $this->render('hce/allergies.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/alergias/nueva', name: 'app_hce_allergy_new', methods: ['GET', 'POST'])]
    public function newAllergy(Request $request, EntityManagerInterface $em): Response
    {
        $item = new PatientAllergy();
        $form = $this->createForm(PatientAllergyType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Alergia o alerta registrada.');

            return $this->respondFormSuccess($request, 'app_hce_allergies');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/allergy_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Registrar alergia o alerta',
                'formAction' => $this->generateUrl('app_hce_allergy_new'),
                'cancelRoute' => 'app_hce_allergies',
            ],
        );
    }

    #[Route('/alergias/{id}/estado', name: 'app_hce_allergy_toggle', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggleAllergy(PatientAllergy $allergy, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('toggle_allergy_'.$allergy->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $allergy->setIsActive(!$allergy->isActive());
        $em->flush();
        $this->addFlash('success', 'Estado de alerta actualizado.');

        return $this->redirectToRoute('app_hce_allergies');
    }

    #[Route('/evolucion', name: 'app_hce_soap', methods: ['GET'])]
    public function soap(SoapNoteRepository $repository): Response
    {
        return $this->render('hce/soap.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/evolucion/nueva', name: 'app_hce_soap_new', methods: ['GET', 'POST'])]
    public function newSoap(Request $request, EntityManagerInterface $em): Response
    {
        $item = new SoapNote();
        $form = $this->createForm(SoapNoteType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Nota de evolución SOAP registrada.');

            return $this->respondFormSuccess($request, 'app_hce_soap');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/soap_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Nueva evolución (SOAP)',
                'formAction' => $this->generateUrl('app_hce_soap_new'),
                'cancelRoute' => 'app_hce_soap',
            ],
        );
    }

    #[Route('/diagnosticos', name: 'app_hce_diagnoses', methods: ['GET'])]
    public function diagnoses(ClinicalDiagnosisRepository $repository): Response
    {
        return $this->render('hce/diagnoses.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/diagnosticos/nuevo', name: 'app_hce_diagnosis_new', methods: ['GET', 'POST'])]
    public function newDiagnosis(Request $request, EntityManagerInterface $em): Response
    {
        $item = new ClinicalDiagnosis();
        $form = $this->createForm(ClinicalDiagnosisType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Diagnóstico CIE registrado.');

            return $this->respondFormSuccess($request, 'app_hce_diagnoses');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/diagnosis_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Registrar diagnóstico (CIE-10/11)',
                'formAction' => $this->generateUrl('app_hce_diagnosis_new'),
                'cancelRoute' => 'app_hce_diagnoses',
            ],
        );
    }

    #[Route('/plantillas', name: 'app_hce_templates', methods: ['GET'])]
    public function templates(ClinicalTemplateRepository $repository): Response
    {
        return $this->render('hce/templates.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/plantillas/nueva', name: 'app_hce_template_new', methods: ['GET', 'POST'])]
    public function newTemplate(Request $request, EntityManagerInterface $em): Response
    {
        $item = new ClinicalTemplate();
        $form = $this->createForm(ClinicalTemplateType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Plantilla clínica guardada.');

            return $this->respondFormSuccess($request, 'app_hce_templates');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/template_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Nueva plantilla clínica',
                'formAction' => $this->generateUrl('app_hce_template_new'),
                'cancelRoute' => 'app_hce_templates',
            ],
        );
    }

    #[Route('/plantillas/{id}/editar', name: 'app_hce_template_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editTemplate(ClinicalTemplate $item, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ClinicalTemplateType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Plantilla actualizada.');

            return $this->respondFormSuccess($request, 'app_hce_templates');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/template_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Editar plantilla clínica',
                'formAction' => $this->generateUrl('app_hce_template_edit', ['id' => $item->getId()]),
                'cancelRoute' => 'app_hce_templates',
            ],
        );
    }

    #[Route('/adjuntos', name: 'app_hce_attachments', methods: ['GET'])]
    #[IsGranted(new Expression("is_granted('ROLE_MEDICO') or is_granted('ROLE_ENFERMERIA') or is_granted('ROLE_ADMIN')"))]
    public function attachments(ClinicalAttachmentRepository $repository): Response
    {
        return $this->render('hce/attachments.html.twig', [
            'items' => $repository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/adjuntos/nuevo', name: 'app_hce_attachment_new', methods: ['GET', 'POST'])]
    #[IsGranted(new Expression("is_granted('ROLE_MEDICO') or is_granted('ROLE_ENFERMERIA') or is_granted('ROLE_ADMIN')"))]
    public function newAttachment(
        Request $request,
        EntityManagerInterface $em,
        #[Autowire('%kernel.project_dir%/var/uploads/hce')] string $uploadDir,
    ): Response {
        $item = new ClinicalAttachment();
        $form = $this->createForm(ClinicalAttachmentType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $file */
            $file = $form->get('attachmentFile')->getData();
            if ($file instanceof UploadedFile) {
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $filename = sprintf('%s.%s', bin2hex(random_bytes(8)), $file->guessExtension() ?: 'bin');
                $file->move($uploadDir, $filename);
                $item->setFilePath('var/uploads/hce/'.$filename);
            }

            $em->persist($item);
            $em->flush();
            $this->addFlash('success', 'Adjunto clínico guardado.');

            return $this->respondFormSuccess($request, 'app_hce_attachments');
        }

        return $this->renderModalOrPage(
            $request,
            $form,
            'hce/partials/attachment_form.html.twig',
            'hce/form_page.html.twig',
            [
                'pageTitle' => 'Subir adjunto clínico',
                'formAction' => $this->generateUrl('app_hce_attachment_new'),
                'cancelRoute' => 'app_hce_attachments',
            ],
        );
    }

    #[Route('/adjuntos/{id}/descargar', name: 'app_hce_attachment_download', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted(new Expression("is_granted('ROLE_MEDICO') or is_granted('ROLE_ENFERMERIA') or is_granted('ROLE_ADMIN')"))]
    public function downloadAttachment(
        ClinicalAttachment $attachment,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $relativePath = (string) $attachment->getFilePath();
        if ($relativePath === '') {
            throw $this->createNotFoundException('Archivo no encontrado.');
        }

        $baseUploadDir = realpath($projectDir.'/var/uploads/hce');
        $fullPath = realpath($projectDir.'/'.$relativePath);
        if ($baseUploadDir === false || $fullPath === false || !str_starts_with($fullPath, $baseUploadDir) || !is_file($fullPath)) {
            throw $this->createNotFoundException('Archivo no disponible.');
        }

        return (new BinaryFileResponse($fullPath))
            ->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, basename($fullPath));
    }

    #[Route('/cierre', name: 'app_hce_signoff', methods: ['GET'])]
    public function signoff(
        ClinicalAnamnesisRepository $anamnesisRepository,
        SoapNoteRepository $soapRepository,
    ): Response {
        return $this->render('hce/signoff.html.twig', [
            'anamneses' => $anamnesisRepository->findBy([], ['id' => 'DESC']),
            'soapNotes' => $soapRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/cierre/firmar', name: 'app_hce_signoff_sign', methods: ['POST'])]
    public function signRecord(
        Request $request,
        ClinicalAnamnesisRepository $anamnesisRepository,
        SoapNoteRepository $soapRepository,
        EntityManagerInterface $em,
    ): Response {
        $type = (string) $request->request->get('type');
        $id = $request->request->getInt('id');

        if (!$this->isCsrfTokenValid('sign_hce_'.$type.'_'.$id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $record = match ($type) {
            'anamnesis' => $anamnesisRepository->find($id),
            'soap' => $soapRepository->find($id),
            default => null,
        };

        if ($record && !$record->isSigned()) {
            $user = $this->getUser();
            $signer = $user instanceof User ? ($user->getFullName() ?: $user->getUserIdentifier()) : 'Profesional';
            $record->setIsSigned(true);
            $record->setSignedBy($signer);
            $record->setSignedAt(new \DateTimeImmutable());
            $em->flush();
            $this->addFlash('success', 'Registro clínico firmado y cerrado.');
        }

        return $this->redirectToRoute('app_hce_signoff');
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
            'partialTemplate' => $partialTemplate,
        ]);
    }
}
