<?php

namespace App\EventSubscriber;

use App\Service\AuditLogger;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use Symfony\Bundle\SecurityBundle\Security;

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
            KernelEvents::CONTROLLER => 'onKernelController',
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

    public function onKernelController(ControllerEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $route = (string) $request->attributes->get('_route', '');
        if (!str_starts_with($route, 'app_hce_')) {
            return;
        }

        if (!$this->security->getUser()) {
            return;
        }

        $this->auditLogger->log(
            'ACCESS_HCE',
            'Historia Clínica (HCE)',
            sprintf('Acceso a ruta clínica %s (%s).', $route, $request->getPathInfo()),
        );
    }
}
