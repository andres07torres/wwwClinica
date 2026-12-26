<?php

namespace App\Controller;

use App\Entity\LabOrder;
use App\Entity\User;
use App\Form\LabDicomType;
use App\Form\LabOrderType;
use App\Form\LabResultType;
use App\Form\LabSampleType;
use App\Repository\LabOrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/laboratorio')]
#[IsGranted('ROLE_USER')]
final class LabController extends AbstractController
{
    #[Route('', name: 'app_lab_index', methods: ['GET'])]
    public function index(Request $request, LabOrderRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('lab/index.html.twig', [
            'orders' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/ordenes/nueva', name: 'app_lab_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        LabOrderRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $order = new LabOrder();
        $user = $this->getUser();
        if ($user instanceof User && $user->getFullName()) {
            $order->setRequestedBy($user->getFullName());
        }

        $form = $this->createForm(LabOrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $order->setOrderCode($repository->generateNextCode());
            $em->persist($order);
            $em->flush();

            $this->addFlash('success', sprintf('Orden %s creada correctamente.', $order->getOrderCode()));

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_lab_index'),
                ]);
            }

            return $this->redirectToRoute('app_lab_index');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'lab/partials/order_form.html.twig',
            'lab/form_page.html.twig',
            $this->generateUrl('app_lab_new'),
            'Nueva orden de examen',
            'app_lab_index',
        );
    }

    #[Route('/muestras', name: 'app_lab_samples', methods: ['GET'])]
    public function samples(Request $request, LabOrderRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('lab/samples.html.twig', [
            'orders' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/muestra', name: 'app_lab_collect_sample', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function collectSample(
        LabOrder $order,
        Request $request,
        LabOrderRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        if (!$order->getSampleCode()) {
            $order->setSampleCode($repository->generateSampleCode((int) $order->getId()));
        }

        $user = $this->getUser();
        if (!$order->getSampleCollectedBy() && $user instanceof User && $user->getFullName()) {
            $order->setSampleCollectedBy($user->getFullName());
        }

        $form = $this->createForm(LabSampleType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $order->setSampleCollectedAt(new \DateTimeImmutable());
            if ($order->getStatus() === 'Solicitada') {
                $order->setStatus('Muestra tomada');
            }
            $em->flush();

            $this->addFlash('success', sprintf('Muestra %s registrada para la orden %s.', $order->getSampleCode(), $order->getOrderCode()));

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_lab_samples'),
                ]);
            }

            return $this->redirectToRoute('app_lab_samples');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'lab/partials/sample_form.html.twig',
            'lab/form_page.html.twig',
            $this->generateUrl('app_lab_collect_sample', ['id' => $order->getId()]),
            sprintf('Toma de muestra (%s)', $order->getOrderCode()),
            'app_lab_samples',
        );
    }

    #[Route('/resultados', name: 'app_lab_results', methods: ['GET'])]
    public function results(Request $request, LabOrderRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('lab/results.html.twig', [
            'orders' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/resultado', name: 'app_lab_record_result', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function recordResult(
        LabOrder $order,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $form = $this->createForm(LabResultType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $reportedBy = $user instanceof User && $user->getFullName()
                ? $user->getFullName()
                : ($user?->getUserIdentifier() ?? 'Laboratorio');

            $order->setStatus('Completada');
            $order->setReportedBy($reportedBy);
            $order->setReportedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', sprintf('Resultado registrado para la orden %s.', $order->getOrderCode()));

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_lab_results'),
                ]);
            }

            return $this->redirectToRoute('app_lab_results');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'lab/partials/result_form.html.twig',
            'lab/form_page.html.twig',
            $this->generateUrl('app_lab_record_result', ['id' => $order->getId()]),
            sprintf('Registrar resultado (%s)', $order->getOrderCode()),
            'app_lab_results',
        );
    }

    #[Route('/dicom', name: 'app_lab_dicom', methods: ['GET'])]
    public function dicom(Request $request, LabOrderRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('lab/dicom.html.twig', [
            'studies' => $repository->findImagingStudies($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/dicom', name: 'app_lab_dicom_update', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function dicomUpdate(
        LabOrder $order,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        if (!$order->getStudyUid()) {
            $order->setStudyUid(sprintf('1.2.840.113619.2.55.%s.%d', date('Ymd'), $order->getId()));
        }

        $form = $this->createForm(LabDicomType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', sprintf('Estudio DICOM vinculado a la orden %s.', $order->getOrderCode()));

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_lab_dicom'),
                ]);
            }

            return $this->redirectToRoute('app_lab_dicom');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'lab/partials/dicom_form.html.twig',
            'lab/form_page.html.twig',
            $this->generateUrl('app_lab_dicom_update', ['id' => $order->getId()]),
            sprintf('Vincular estudio DICOM / PACS (%s)', $order->getOrderCode()),
            'app_lab_dicom',
        );
    }

    #[Route('/{id}/visor', name: 'app_lab_dicom_viewer', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function dicomViewer(LabOrder $order, Request $request): Response
    {
        if ($request->isXmlHttpRequest()) {
            return $this->render('lab/partials/dicom_viewer.html.twig', [
                'study' => $order,
            ]);
        }

        return $this->render('lab/dicom_viewer_page.html.twig', [
            'study' => $order,
        ]);
    }

    #[Route('/alertas', name: 'app_lab_alerts', methods: ['GET'])]
    public function alerts(Request $request, LabOrderRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('lab/alerts.html.twig', [
            'alerts' => $repository->findCriticalAlerts($search),
            'search' => $search,
        ]);
    }

    #[Route('/{id}/alertas/confirmar', name: 'app_lab_acknowledge_alert', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function acknowledgeAlert(
        LabOrder $order,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        if (!$this->isCsrfTokenValid('lab_ack_'.$order->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_lab_alerts');
        }

        $user = $this->getUser();
        $ackedBy = $user instanceof User && $user->getFullName()
            ? $user->getFullName()
            : ($user?->getUserIdentifier() ?? 'Usuario');

        $order->setCriticalAcknowledged(true);
        $order->setCriticalAcknowledgedBy($ackedBy);
        $order->setCriticalAcknowledgedAt(new \DateTimeImmutable());
        $em->flush();

        $this->addFlash('success', sprintf('Alerta crítica de la orden %s confirmada.', $order->getOrderCode()));

        return $this->redirectToRoute('app_lab_alerts');
    }

    private function renderFormResponse(
        Request $request,
        \Symfony\Component\Form\FormInterface $form,
        string $modalTemplate,
        string $pageTemplate,
        string $formAction,
        string $pageTitle,
        string $backRoute,
    ): Response {
        if ($request->isXmlHttpRequest()) {
            $status = $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;

            return $this->render($modalTemplate, [
                'form' => $form,
                'formAction' => $formAction,
                'backRoute' => $backRoute,
                'isModal' => true,
            ], new Response(status: $status));
        }

        return $this->render($pageTemplate, [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
