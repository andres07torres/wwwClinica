<?php

namespace App\Service;

use App\Entity\AuditLog;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

final class AuditLogger
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly Security $security,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function log(
        string $action,
        string $module,
        string $description,
        ?string $entityType = null,
        ?string $entityId = null,
    ): void {
        $user = $this->security->getUser();
        $email = $user?->getUserIdentifier() ?? 'sistema@clinica.local';
        $name = $user instanceof User && $user->getFullName() ? $user->getFullName() : $email;
        $ip = $this->requestStack->getCurrentRequest()?->getClientIp();

        $entry = new AuditLog(
            $email,
            $name,
            $action,
            $module,
            $description,
            $entityType,
            $entityId,
            $ip,
        );

        $this->em->persist($entry);
        $this->em->flush();
    }
}
