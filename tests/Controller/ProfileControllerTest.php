<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProfileControllerTest extends WebTestCase
{
    public function testProfileRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/mi-perfil');
        self::assertResponseRedirects('/iniciar-sesion');
    }

    public function testAuthenticatedUserCanUpdateProfileInfo(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $user = (new User())
            ->setEmail(sprintf('perfil_%s@clinica.local', bin2hex(random_bytes(5))))
            ->setFullName('Usuario Perfil Original')
            ->setRoles(['ROLE_USER'])
            ->setPassword('$2y$13$dummyhashedpasswordfortestingonly123456789012345678901')
            ->setIsActive(true);
        $em->persist($user);
        $em->flush();

        try {
            $client->loginUser($user);
            $crawler = $client->request('GET', '/mi-perfil?tab=info');
            self::assertResponseIsSuccessful();

            $form = $crawler->selectButton('Guardar')->form([
                'profile_info[fullName]' => 'Usuario Perfil Actualizado',
                'profile_info[email]' => $user->getEmail(),
                'profile_info[phone]' => '0998887777',
                'profile_info[jobTitle]' => 'Médico General',
            ]);
            $client->submit($form);
            self::assertResponseRedirects('/mi-perfil?tab=info');

            $em->clear();
            $reloaded = $em->find(User::class, $user->getId());
            self::assertSame('Usuario Perfil Actualizado', $reloaded?->getFullName());
            self::assertSame('0998887777', $reloaded?->getPhone());
            self::assertSame('Médico General', $reloaded?->getJobTitle());
        } finally {
            $managed = $em->find(User::class, $user->getId());
            if ($managed !== null) {
                $em->remove($managed);
                $em->flush();
            }
        }
    }
}
