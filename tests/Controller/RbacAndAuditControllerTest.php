<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RbacAndAuditControllerTest extends WebTestCase
{
    public function testRbacAndAuditRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/usuarios',
            '/usuarios/nuevo',
            '/usuarios/roles',
            '/usuarios/roles/nuevo',
            '/usuarios/permisos',
            '/auditoria/accesos-hce',
            '/auditoria/cambios',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
