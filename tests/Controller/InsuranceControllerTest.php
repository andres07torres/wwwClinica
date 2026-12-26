<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InsuranceControllerTest extends WebTestCase
{
    public function testInsuranceRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/seguros/aseguradoras',
            '/seguros/aseguradoras/nuevo',
            '/seguros/elegibilidad',
            '/seguros/elegibilidad/nueva',
            '/seguros/autorizaciones',
            '/seguros/autorizaciones/nueva',
            '/seguros/liquidaciones',
            '/seguros/liquidaciones/nueva',
            '/seguros/glosas',
            '/seguros/glosas/nueva',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
