<?php

namespace App\EventSubscriber;

use App\Service\AuditLogger;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class AuditSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly Security $security,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLoginSuccess',
            KernelEvents::RESPONSE => 'onKernelResponse',
        ];
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        $this->auditLogger->log(
            'LOGIN',
            'Autenticación',
            sprintf('Inicio de sesión exitoso de %s.', $user->getUserIdentifier()),
            'User',
            method_exists($user, 'getId') ? (string) $user->getId() : null,
        );
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $statusCode = $event->getResponse()->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            return;
        }

        $request = $event->getRequest();
        $route = (string) $request->attributes->get('_route', '');
        if (!str_starts_with($route, 'app_hce_')) {
            return;
        }

        $user = $this->security->getUser();
        if (!$user) {
            return;
        }

        $attachmentId = $request->attributes->get('attachment');
        $entityType = $attachmentId !== null ? 'ClinicalAttachment' : 'User';
        $entityId = is_object($attachmentId) && method_exists($attachmentId, 'getId')
            ? (string) $attachmentId->getId()
            : ($request->attributes->has('id') ? (string) $request->attributes->get('id') : (method_exists($user, 'getId') ? (string) $user->getId() : null));

        $this->auditLogger->log(
            'ACCESS_HCE',
            'Historia Clínica (HCE)',
            sprintf('Acceso a ruta clínica %s (%s) por usuario #%s.', $route, $request->getPathInfo(), method_exists($user, 'getId') ? (string) $user->getId() : $user->getUserIdentifier()),
            $entityType,
            $entityId,
        );
    }
}
