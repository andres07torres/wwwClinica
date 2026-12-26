<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;

final class UserControllerTest extends WebTestCase
{
    public function testAnonymousUserIsRedirectedToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/usuarios');

        self::assertResponseRedirects('/iniciar-sesion');
    }

    public function testUserManagementRequiresRoleAdmin(): void
    {
        self::bootKernel();
        $decisionManager = static::getContainer()->get(AccessDecisionManagerInterface::class);

        $regularUser = (new User())
            ->setEmail('medico@clinica.ec')
            ->setFullName('Dr. Prueba')
            ->setRoles(['ROLE_USER']);
        $regularToken = new UsernamePasswordToken($regularUser, 'main', $regularUser->getRoles());

        $adminUser = (new User())
            ->setEmail('admin@clinica.ec')
            ->setFullName('Admin Prueba')
            ->setRoles(['ROLE_ADMIN']);
        $adminToken = new UsernamePasswordToken($adminUser, 'main', $adminUser->getRoles());

        self::assertFalse($decisionManager->decide($regularToken, ['ROLE_ADMIN']));
        self::assertTrue($decisionManager->decide($adminToken, ['ROLE_ADMIN']));
    }
}
