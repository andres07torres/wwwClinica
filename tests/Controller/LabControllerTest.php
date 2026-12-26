<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LabControllerTest extends WebTestCase
{
    public function testLabRoutesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/laboratorio',
            '/laboratorio/ordenes/nueva',
            '/laboratorio/muestras',
            '/laboratorio/resultados',
            '/laboratorio/dicom',
            '/laboratorio/alertas',
        ] as $path) {
            $client->request('GET', $path);
            $this->assertResponseRedirects('/iniciar-sesion');
        }
    }
}
