<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NursingControllerTest extends WebTestCase
{
    public function testNursingRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/enfermeria/signos-vitales',
            '/enfermeria/signos-vitales/nuevo',
            '/enfermeria/escalas',
            '/enfermeria/escalas/nueva',
            '/enfermeria/evolucion',
            '/enfermeria/evolucion/nueva',
            '/enfermeria/mar',
            '/enfermeria/mar/nuevo',
            '/enfermeria/balance-hidrico',
            '/enfermeria/balance-hidrico/nuevo',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
