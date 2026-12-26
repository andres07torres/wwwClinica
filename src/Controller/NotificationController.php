<?php

namespace App\Controller;

use App\Entity\NotificationRead;
use App\Entity\User;
use App\Repository\AppointmentRepository;
use App\Repository\LabOrderRepository;
use App\Repository\NotificationReadRepository;
use App\Repository\PharmacyBatchRepository;
use App\Repository\PharmacyItemRepository;
use App\Repository\SoapNoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class NotificationController extends AbstractController
{
    #[Route('/notificaciones', name: 'app_notifications_index', methods: ['GET'])]
    public function index(
        AppointmentRepository $appointmentRepository,
        LabOrderRepository $labOrderRepository,
        PharmacyItemRepository $pharmacyItemRepository,
        PharmacyBatchRepository $pharmacyBatchRepository,
        SoapNoteRepository $soapNoteRepository,
        NotificationReadRepository $readRepository,
    ): Response {
        $user = $this->getUser();
        $items = $user instanceof User
            ? $this->buildNotifications(
                $user,
                $appointmentRepository,
                $labOrderRepository,
                $pharmacyItemRepository,
                $pharmacyBatchRepository,
                $soapNoteRepository,
                $readRepository,
            )
            : [];

        $unreadCount = count(array_filter($items, static fn (array $item): bool => !$item['isRead']));

        return $this->render('notifications/index.html.twig', [
            'notifications' => $items,
            'unreadCount' => $unreadCount,
        ]);
    }

    #[Route('/notificaciones/resumen', name: 'app_notifications_summary', methods: ['GET'])]
    public function summary(
        AppointmentRepository $appointmentRepository,
        LabOrderRepository $labOrderRepository,
        PharmacyItemRepository $pharmacyItemRepository,
        PharmacyBatchRepository $pharmacyBatchRepository,
        SoapNoteRepository $soapNoteRepository,
        NotificationReadRepository $readRepository,
    ): JsonResponse {
        $user = $this->getUser();
        $items = $user instanceof User
            ? $this->buildNotifications(
                $user,
                $appointmentRepository,
                $labOrderRepository,
                $pharmacyItemRepository,
                $pharmacyBatchRepository,
                $soapNoteRepository,
                $readRepository,
            )
            : [];

        $unreadItems = array_values(array_filter($items, static fn (array $item): bool => !$item['isRead']));

        return $this->json([
            'total' => count($unreadItems),
            'totalAll' => count($items),
            'items' => $items,
        ]);
    }

    #[Route('/notificaciones/leer', name: 'app_notifications_mark_read', methods: ['POST'])]
    public function markRead(
        Request $request,
        AppointmentRepository $appointmentRepository,
        LabOrderRepository $labOrderRepository,
        PharmacyItemRepository $pharmacyItemRepository,
        PharmacyBatchRepository $pharmacyBatchRepository,
        SoapNoteRepository $soapNoteRepository,
        NotificationReadRepository $readRepository,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$request->isXmlHttpRequest() && !$this->isCsrfTokenValid('notifications_read', (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_notifications_index');
        }

        $key = trim((string) $request->request->get('key', 'all'));
        $items = $this->buildNotifications(
            $user,
            $appointmentRepository,
            $labOrderRepository,
            $pharmacyItemRepository,
            $pharmacyBatchRepository,
            $soapNoteRepository,
            $readRepository,
        );

        $existing = $readRepository->getReadKeysForUser($user);
        foreach ($items as $item) {
            if ($key !== 'all' && $item['key'] !== $key) {
                continue;
            }
            if (!isset($existing[$item['key']])) {
                $em->persist(new NotificationRead($user, $item['key']));
            }
        }
        $em->flush();

        if ($request->isXmlHttpRequest()) {
            return $this->json(['success' => true]);
        }

        $this->addFlash('success', $key === 'all' ? 'Todas las notificaciones marcadas como leídas.' : 'Notificación marcada como leída.');

        return $this->redirectToRoute('app_notifications_index');
    }

    /**
     * @return list<array{key: string, title: string, detail: string, level: string, url: string, isRead: bool}>
     */
    private function buildNotifications(
        User $user,
        AppointmentRepository $appointmentRepository,
        LabOrderRepository $labOrderRepository,
        PharmacyItemRepository $pharmacyItemRepository,
        PharmacyBatchRepository $pharmacyBatchRepository,
        SoapNoteRepository $soapNoteRepository,
        NotificationReadRepository $readRepository,
    ): array {
        $readMap = $readRepository->getReadKeysForUser($user);
        $items = [];

        $inRoomCount = $appointmentRepository->count(['status' => 'En sala']);
        if ($inRoomCount > 0) {
            $items[] = [
                'key' => 'agenda_in_room',
                'title' => sprintf('%d paciente(s) en sala de espera', $inRoomCount),
                'detail' => 'Agenda y Citas · Check-in y sala',
                'level' => 'info',
                'url' => $this->generateUrl('app_agenda_checkin'),
                'isRead' => isset($readMap['agenda_in_room']),
            ];
        }

        $criticalLabs = array_filter(
            $labOrderRepository->findCriticalAlerts(),
            static fn ($l): bool => !$l->isCriticalAcknowledged()
        );
        if (count($criticalLabs) > 0) {
            $items[] = [
                'key' => 'lab_critical',
                'title' => sprintf('%d alerta(s) crítica(s) de laboratorio', count($criticalLabs)),
                'detail' => 'Laboratorio · Pendientes de lectura',
                'level' => 'danger',
                'url' => $this->generateUrl('app_lab_alerts'),
                'isRead' => isset($readMap['lab_critical']),
            ];
        }

        $lowStockCount = count($pharmacyItemRepository->findLowStock());
        if ($lowStockCount > 0) {
            $items[] = [
                'key' => 'pharmacy_low_stock',
                'title' => sprintf('%d producto(s) bajo stock mínimo', $lowStockCount),
                'detail' => 'Farmacia · Alertas de stock',
                'level' => 'warning',
                'url' => $this->generateUrl('app_pharmacy_alerts'),
                'isRead' => isset($readMap['pharmacy_low_stock']),
            ];
        }

        $expiringBatchesCount = count($pharmacyBatchRepository->findExpiringSoon(60));
        if ($expiringBatchesCount > 0) {
            $items[] = [
                'key' => 'pharmacy_expiring',
                'title' => sprintf('%d lote(s) vencidos o por vencer', $expiringBatchesCount),
                'detail' => 'Farmacia · Caducidad (60 días)',
                'level' => 'warning',
                'url' => $this->generateUrl('app_pharmacy_alerts'),
                'isRead' => isset($readMap['pharmacy_expiring']),
            ];
        }

        $unsignedSoapCount = $soapNoteRepository->count(['isSigned' => false]);
        if ($unsignedSoapCount > 0) {
            $items[] = [
                'key' => 'hce_unsigned',
                'title' => sprintf('%d nota(s) SOAP sin firma y cierre', $unsignedSoapCount),
                'detail' => 'HCE · Firma y cierre',
                'level' => 'info',
                'url' => $this->generateUrl('app_hce_signoff'),
                'isRead' => isset($readMap['hce_unsigned']),
            ];
        }

        return $items;
    }
}
