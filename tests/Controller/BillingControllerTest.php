<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BillingControllerTest extends WebTestCase
{
    public function testBillingRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/facturacion/tarifarios',
            '/facturacion/tarifarios/nuevo',
            '/facturacion/cobros',
            '/facturacion/cobros/nuevo',
            '/facturacion/facturas',
            '/facturacion/facturas/nueva',
            '/facturacion/medios-pago',
            '/facturacion/medios-pago/nuevo',
            '/facturacion/cierre-caja',
            '/facturacion/cierre-caja/nuevo',
            '/facturacion/notas-credito',
            '/facturacion/notas-credito/nueva',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
