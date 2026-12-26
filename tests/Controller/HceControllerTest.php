<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HceControllerTest extends WebTestCase
{
    public function testHceSubmodulesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/hce/anamnesis',
            '/hce/antecedentes',
            '/hce/alergias',
            '/hce/evolucion',
            '/hce/diagnosticos',
            '/hce/plantillas',
            '/hce/adjuntos',
            '/hce/cierre',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
