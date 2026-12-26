<?php

namespace App\Tests\Security;

use App\Entity\User;
use App\Security\UserChecker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;

final class UserCheckerTest extends TestCase
{
    public function testInactiveUserIsRejected(): void
    {
        $user = (new User())
            ->setEmail('inactivo@clinica.ec')
            ->setFullName('Usuario Inactivo')
            ->setIsActive(false);

        $checker = new UserChecker();

        $this->expectException(CustomUserMessageAccountStatusException::class);
        $this->expectExceptionMessage('Tu cuenta está desactivada. Contacta al administrador.');

        $checker->checkPreAuth($user);
    }

    public function testActiveUserIsAllowed(): void
    {
        $user = (new User())
            ->setEmail('activo@clinica.ec')
            ->setFullName('Usuario Activo')
            ->setIsActive(true);

        $checker = new UserChecker();
        $checker->checkPreAuth($user);

        self::assertTrue($user->isActive());
    }
}
