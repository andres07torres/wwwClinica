<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ConfigControllerTest extends WebTestCase
{
    public function testConfigRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/configuracion/sedes',
            '/configuracion/sedes/nueva',
            '/configuracion/medicos',
            '/configuracion/medicos/nuevo',
            '/configuracion/catalogos',
            '/configuracion/catalogos/nuevo',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
