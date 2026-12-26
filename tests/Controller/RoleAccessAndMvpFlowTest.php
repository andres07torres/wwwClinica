<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RoleAccessAndMvpFlowTest extends WebTestCase
{
    public function testNonAdminReceives403OnRestrictedRoutesAndCanAccessClinicalAndBillingMvp(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $standardUser = $this->createTempUser($em, ['ROLE_MEDICO']);

        try {
            $client->loginUser($standardUser);

            // Rutas administrativas restringidas a ROLE_ADMIN deben devolver 403
            foreach ([
                '/usuarios',
                '/usuarios/roles',
                '/usuarios/permisos',
                '/auditoria/accesos-hce',
                '/auditoria/cambios',
                '/configuracion/sedes',
                '/configuracion/medicos',
                '/configuracion/catalogos',
            ] as $restrictedPath) {
                $client->request('GET', $restrictedPath);
                self::assertResponseStatusCodeSame(403, sprintf('Expected 403 on %s for non-admin user.', $restrictedPath));
            }

            // Rutas prioritarias del MVP (HCE, Recetas y Caja) deben responder 200
            foreach ([
                '/hce/anamnesis',
                '/hce/evolucion',
                '/hce/diagnosticos',
                '/hce/alergias',
                '/hce/adjuntos',
                '/recetas',
                '/recetas/historial',
                '/recetas/pdf',
                '/facturacion/tarifarios',
                '/facturacion/cobros',
                '/facturacion/medios-pago',
                '/facturacion/cierre-caja',
            ] as $mvpPath) {
                $client->request('GET', $mvpPath);
                self::assertResponseIsSuccessful(sprintf('Expected 200 on %s for authenticated user.', $mvpPath));
            }
        } finally {
            $this->removeTempUser($em, $standardUser);
        }
    }

    public function testAdminCanAccessRbacAuditAndConfigRoutes(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $adminUser = $this->createTempUser($em, ['ROLE_ADMIN']);

        try {
            $client->loginUser($adminUser);

            foreach ([
                '/usuarios',
                '/usuarios/roles',
                '/usuarios/permisos',
                '/auditoria/accesos-hce',
                '/auditoria/cambios',
                '/configuracion/sedes',
                '/configuracion/medicos',
                '/configuracion/catalogos',
            ] as $adminPath) {
                $client->request('GET', $adminPath);
                self::assertResponseIsSuccessful(sprintf('Expected 200 on %s for ROLE_ADMIN.', $adminPath));
            }
        } finally {
            $this->removeTempUser($em, $adminUser);
        }
    }

    /**
     * @param list<string> $roles
     */
    private function createTempUser(EntityManagerInterface $em, array $roles): User
    {
        $user = (new User())
            ->setEmail(sprintf('test_%s@clinica.local', bin2hex(random_bytes(5))))
            ->setFullName('Usuario Prueba Funcional')
            ->setRoles($roles)
            ->setPassword('$2y$13$dummyhashedpasswordfortestingonly123456789012345678901')
            ->setIsActive(true);

        $em->persist($user);
        $em->flush();

        return $user;
    }

    private function removeTempUser(EntityManagerInterface $em, User $user): void
    {
        if ($user->getId() === null) {
            return;
        }

        $managed = $em->find(User::class, $user->getId());
        if ($managed !== null) {
            $em->remove($managed);
            $em->flush();
        }
    }
}
