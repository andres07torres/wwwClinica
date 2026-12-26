<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AgendaControllerTest extends WebTestCase
{
    public function testAgendaSubmodulesRequireAuthentication(): void
    {
        $client = static::createClient();

        foreach ([
            '/agenda/horarios',
            '/agenda/citas',
            '/agenda/espera',
            '/agenda/sala',
            '/agenda/recordatorios',
        ] as $path) {
            $client->request('GET', $path);
            self::assertResponseRedirects('/iniciar-sesion');
        }
    }
}
