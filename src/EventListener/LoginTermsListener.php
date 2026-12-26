<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Event\CheckPassportEvent;

#[AsEventListener(event: CheckPassportEvent::class, priority: 1024)]
final class LoginTermsListener
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function __invoke(CheckPassportEvent $event): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->isMethod('POST') || $request->attributes->get('_route') !== 'app_login') {
            return;
        }

        if (!$request->request->getBoolean('_accept_terms')) {
            throw new CustomUserMessageAuthenticationException('Debes aceptar los términos y condiciones para iniciar sesión.');
        }
    }
}
