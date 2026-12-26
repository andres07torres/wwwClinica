<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PrescriptionControllerTest extends WebTestCase
{
    public function testPrescriptionSubmodulesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/recetas',
            '/recetas/validacion',
            '/recetas/historial',
            '/recetas/renovaciones',
            '/recetas/pdf',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
