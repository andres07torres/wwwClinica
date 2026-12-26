<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NotificationControllerTest extends WebTestCase
{
    public function testNotificationsCenterAndMarkReadFlow(): void
    {
        $client = static::createClient();
        $client->request('GET', '/notificaciones');
        self::assertResponseRedirects('/iniciar-sesion');

        $client->request('GET', '/notificaciones/resumen');
        self::assertResponseRedirects('/iniciar-sesion');

        $em = static::getContainer()->get(EntityManagerInterface::class);
        $user = (new User())
            ->setEmail(sprintf('notif_%s@clinica.local', bin2hex(random_bytes(5))))
            ->setFullName('Usuario Notificaciones')
            ->setRoles(['ROLE_USER'])
            ->setPassword('$2y$13$dummyhashedpasswordfortestingonly123456789012345678901')
            ->setIsActive(true);
        $em->persist($user);
        $em->flush();

        try {
            $client->loginUser($user);

            $client->request('GET', '/notificaciones');
            self::assertResponseIsSuccessful();

            $client->request('GET', '/notificaciones/resumen');
            self::assertResponseIsSuccessful();

            $data = json_decode((string) $client->getResponse()->getContent(), true);
            self::assertIsArray($data);
            self::assertArrayHasKey('total', $data);
            self::assertArrayHasKey('items', $data);

            $client->xmlHttpRequest('POST', '/notificaciones/leer', ['key' => 'all']);
            self::assertResponseIsSuccessful();

            $client->request('GET', '/notificaciones/resumen');
            $afterData = json_decode((string) $client->getResponse()->getContent(), true);
            self::assertSame(0, $afterData['total'] ?? null);
        } finally {
            $managed = $em->find(User::class, $user->getId());
            if ($managed !== null) {
                $em->remove($managed);
                $em->flush();
            }
        }
    }
}
