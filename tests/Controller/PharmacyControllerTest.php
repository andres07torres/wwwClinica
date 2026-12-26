<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PharmacyControllerTest extends WebTestCase
{
    public function testPharmacyRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/farmacia/catalogo',
            '/farmacia/catalogo/nuevo',
            '/farmacia/lotes',
            '/farmacia/lotes/nuevo',
            '/farmacia/alertas',
            '/farmacia/kardex',
            '/farmacia/dispensacion',
            '/farmacia/dispensacion/nueva',
            '/farmacia/compras',
            '/farmacia/compras/nueva',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
