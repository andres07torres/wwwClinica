<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthControllerTest extends WebTestCase
{
    public function testHomeRedirectsToLoginWhenAnonymous(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseRedirects('/iniciar-sesion');
    }

    public function testLoginPageRenders(): void
    {
        $client = static::createClient();
        $client->request('GET', '/iniciar-sesion');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Bienvenido de vuelta');
        self::assertSelectorExists('input[name="_username"]');
        self::assertSelectorExists('input[name="_password"]');
        self::assertSelectorExists('input[name="_accept_terms"]');
    }

    public function testRegistrationPageRenders(): void
    {
        $client = static::createClient();
        $client->request('GET', '/registro');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Crea tu cuenta');
        self::assertSelectorExists('input[name="registration_form[fullName]"]');
        self::assertSelectorExists('input[name="registration_form[email]"]');
        self::assertSelectorExists('input[name="registration_form[agreeTerms]"]');
    }

    public function testLoginFailsWithoutAcceptingTerms(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/iniciar-sesion');

        $form = $crawler->selectButton('Iniciar sesión')->form([
            '_username' => 'medico@clinica.ec',
            '_password' => 'Secreta123!',
        ]);
        $client->submit($form);

        self::assertResponseRedirects('/iniciar-sesion');
        $client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', 'Debes aceptar los términos y condiciones para iniciar sesión.');
    }
}
