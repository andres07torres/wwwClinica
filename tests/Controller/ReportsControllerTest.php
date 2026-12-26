<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ReportsControllerTest extends WebTestCase
{
    public function testReportsRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/reportes/operativos',
            '/reportes/clinicos',
            '/reportes/financieros',
            '/reportes/kpis',
            '/reportes/exportacion',
            '/reportes/exportar/pacientes.xls',
            '/reportes/imprimir/pacientes',
            '/reportes/exportar/pacientes.csv',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
