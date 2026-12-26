<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdmissionControllerTest extends WebTestCase
{
    public function testAdmissionSubmodulesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/admision/pacientes',
            '/admision/duplicados',
            '/admision/consentimientos',
            '/admision/seguros',
            '/admision/nhc',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
