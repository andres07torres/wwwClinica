<?php

namespace App\Controller;

use App\Entity\ClinicalCatalogItem;
use App\Entity\ClinicLocation;
use App\Entity\DoctorProfile;
use App\Form\ClinicalCatalogItemType;
use App\Form\ClinicLocationType;
use App\Form\DoctorProfileType;
use App\Repository\ClinicalCatalogItemRepository;
use App\Repository\ClinicLocationRepository;
use App\Repository\DoctorProfileRepository;
use App\Service\AuditLogger;
use App\Service\ClinicMailer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/configuracion')]
#[IsGranted('ROLE_ADMIN')]
final class ConfigController extends AbstractController
{
    #[Route('/sedes', name: 'app_config_locations', methods: ['GET'])]
    public function locations(Request $request, ClinicLocationRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('config/locations.html.twig', [
            'locations' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/sedes/nueva', name: 'app_config_location_new', methods: ['GET', 'POST'])]
    public function newLocation(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $location = new ClinicLocation();
        $form = $this->createForm(ClinicLocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($location);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Configuración',
                sprintf('Registró sede/consultorio %s (%s - %s).', $location->getCode(), $location->getName(), $location->getOfficeName()),
                'ClinicLocation',
                (string) $location->getId(),
            );

            $this->addFlash('success', sprintf('Sede %s registrada correctamente.', $location->getOfficeName()));

            return $this->redirectOrJson($request, 'app_config_locations');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/location_form.html.twig',
            $this->generateUrl('app_config_location_new'),
            'Nueva sede / consultorio',
            'app_config_locations',
        );
    }

    #[Route('/sedes/{id}/editar', name: 'app_config_location_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editLocation(
        ClinicLocation $location,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(ClinicLocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $auditLogger->log(
                'UPDATE',
                'Configuración',
                sprintf('Actualizó sede/consultorio %s (%s).', $location->getCode(), $location->getOfficeName()),
                'ClinicLocation',
                (string) $location->getId(),
            );

            $this->addFlash('success', sprintf('Sede %s actualizada.', $location->getOfficeName()));

            return $this->redirectOrJson($request, 'app_config_locations');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/location_form.html.twig',
            $this->generateUrl('app_config_location_edit', ['id' => $location->getId()]),
            sprintf('Editar sede (%s)', $location->getCode()),
            'app_config_locations',
        );
    }

    #[Route('/medicos', name: 'app_config_doctors', methods: ['GET'])]
    public function doctors(Request $request, DoctorProfileRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('config/doctors.html.twig', [
            'doctors' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/medicos/nuevo', name: 'app_config_doctor_new', methods: ['GET', 'POST'])]
    public function newDoctor(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $doctor = new DoctorProfile();
        $form = $this->createForm(DoctorProfileType::class, $doctor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($doctor);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Configuración',
                sprintf('Registró médico %s (%s, %s).', $doctor->getFullName(), $doctor->getSpecialty(), $doctor->getLicenseNumber()),
                'DoctorProfile',
                (string) $doctor->getId(),
            );

            $this->addFlash('success', sprintf('Médico %s registrado correctamente.', $doctor->getFullName()));

            return $this->redirectOrJson($request, 'app_config_doctors');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/doctor_form.html.twig',
            $this->generateUrl('app_config_doctor_new'),
            'Nuevo médico / especialidad',
            'app_config_doctors',
        );
    }

    #[Route('/medicos/{id}/editar', name: 'app_config_doctor_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editDoctor(
        DoctorProfile $doctor,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(DoctorProfileType::class, $doctor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $auditLogger->log(
                'UPDATE',
                'Configuración',
                sprintf('Actualizó perfil médico %s (%s).', $doctor->getFullName(), $doctor->getSpecialty()),
                'DoctorProfile',
                (string) $doctor->getId(),
            );

            $this->addFlash('success', sprintf('Médico %s actualizado.', $doctor->getFullName()));

            return $this->redirectOrJson($request, 'app_config_doctors');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/doctor_form.html.twig',
            $this->generateUrl('app_config_doctor_edit', ['id' => $doctor->getId()]),
            sprintf('Editar médico (%s)', $doctor->getFullName()),
            'app_config_doctors',
        );
    }

    #[Route('/catalogos', name: 'app_config_catalogs', methods: ['GET'])]
    public function catalogs(Request $request, ClinicalCatalogItemRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('config/catalogs.html.twig', [
            'items' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/catalogos/nuevo', name: 'app_config_catalog_new', methods: ['GET', 'POST'])]
    public function newCatalogItem(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $item = new ClinicalCatalogItem();
        $form = $this->createForm(ClinicalCatalogItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Configuración',
                sprintf('Agregó ítem de catálogo [%s] %s - %s.', $item->getCatalogType(), $item->getCode(), $item->getName()),
                'ClinicalCatalogItem',
                (string) $item->getId(),
            );

            $this->addFlash('success', sprintf('Ítem %s agregado al catálogo.', $item->getCode()));

            return $this->redirectOrJson($request, 'app_config_catalogs');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/catalog_form.html.twig',
            $this->generateUrl('app_config_catalog_new'),
            'Nuevo ítem de catálogo clínico',
            'app_config_catalogs',
        );
    }

    #[Route('/catalogos/{id}/editar', name: 'app_config_catalog_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editCatalogItem(
        ClinicalCatalogItem $item,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(ClinicalCatalogItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $auditLogger->log(
                'UPDATE',
                'Configuración',
                sprintf('Actualizó ítem de catálogo [%s] %s.', $item->getCatalogType(), $item->getCode()),
                'ClinicalCatalogItem',
                (string) $item->getId(),
            );

            $this->addFlash('success', sprintf('Ítem %s actualizado.', $item->getCode()));

            return $this->redirectOrJson($request, 'app_config_catalogs');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'config/partials/catalog_form.html.twig',
            $this->generateUrl('app_config_catalog_edit', ['id' => $item->getId()]),
            sprintf('Editar ítem (%s)', $item->getCode()),
            'app_config_catalogs',
        );
    }

    private function redirectOrJson(Request $request, string $route): Response
    {
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'success' => true,
                'redirect' => $this->generateUrl($route),
            ]);
        }

        return $this->redirectToRoute($route);
    }

    #[Route('/correos/{type}', name: 'app_config_email_preview', defaults: ['type' => 'pago'], methods: ['GET'])]
    public function emailPreview(string $type, ClinicMailer $clinicMailer): Response
    {
        $now = new \DateTimeImmutable();

        $emailHtml = match ($type) {
            'cita' => $clinicMailer->renderTemplate('emails/appointment_notification.html.twig', [
                'patientName' => 'Valentina Vega Rodríguez',
                'scheduledAt' => $now->modify('+1 day 10:30'),
                'doctorName' => 'Dr. Carlos Mendoza',
                'specialty' => 'Medicina Interna',
                'room' => 'Consultorio 204 · Sede Matriz',
                'status' => 'Confirmada',
            ]),
            'receta' => $clinicMailer->renderTemplate('emails/prescription_ready.html.twig', [
                'prescriptionCode' => 'RX-2026-0418',
                'patientName' => 'Valentina Vega Rodríguez',
                'doctorName' => 'Dr. Carlos Mendoza',
                'medication' => 'Losartán 50 mg',
                'dosage' => '1 tableta',
                'frequency' => 'Cada 24 horas',
                'duration' => '30 días',
                'instructions' => 'Tomar en la mañana con abundante agua.',
            ]),
            'general' => $clinicMailer->renderTemplate('emails/general_notification.html.twig', [
                'recipientName' => 'Valentina Vega Rodríguez',
                'title' => 'Resultados de laboratorio disponibles',
                'category' => 'Laboratorio',
                'message' => 'Sus exámenes clínicos ya fueron validados por nuestro equipo y se encuentran disponibles en recepción.',
                'details' => [
                    'Orden' => 'LAB-2026-0912',
                    'Fecha de validación' => $now->format('d/m/Y H:i'),
                    'Sede' => 'Sede Matriz',
                ],
                'ctaLabel' => 'Ingresar al sistema',
                'ctaUrl' => $this->generateUrl('app_home', [], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
            ]),
            default => $clinicMailer->renderTemplate('emails/payment_confirmation.html.twig', [
                'receiptNumber' => 'COB-2026-1000',
                'patientName' => 'Valentina Vega Rodríguez',
                'paidAt' => $now,
                'concept' => 'Consulta médica ambulatoria',
                'copayAmount' => 17.00,
                'paymentMethod' => 'Tarjeta / Transferencia',
                'totalAmount' => 65.00,
            ]),
        };

        $activeType = in_array($type, ['pago', 'cita', 'receta', 'general'], true) ? $type : 'pago';

        return $this->render('config/email_preview.html.twig', [
            'activeType' => $activeType,
            'emailHtml' => $emailHtml,
        ]);
    }

    private function renderFormResponse(
        Request $request,
        FormInterface $form,
        string $modalTemplate,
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

        return $this->render('config/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
