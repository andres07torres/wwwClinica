<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileInfoType;
use App\Form\ProfilePasswordType;
use App\Form\ProfilePhotoType;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mi-perfil')]
#[IsGranted('ROLE_USER')]
final class ProfileController extends AbstractController
{
    #[Route('', name: 'app_profile', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        AuditLogger $auditLogger,
        #[Autowire('%kernel.project_dir%/var/uploads/avatars')] string $uploadDir,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $activeTab = (string) $request->query->get('tab', 'info');

        $infoForm = $this->createForm(ProfileInfoType::class, $user);
        $photoForm = $this->createForm(ProfilePhotoType::class);
        $passwordForm = $this->createForm(ProfilePasswordType::class);

        $infoForm->handleRequest($request);
        if ($infoForm->isSubmitted()) {
            $activeTab = 'info';
            if ($infoForm->isValid()) {
                $em->flush();
                $auditLogger->log('UPDATE', 'Mi Perfil', sprintf('Actualizó su información personal (%s).', $user->getEmail()), 'User', (string) $user->getId());
                $this->addFlash('success', 'Información de perfil actualizada correctamente.');

                return $this->redirectToRoute('app_profile', ['tab' => 'info']);
            }
        }

        $photoForm->handleRequest($request);
        if ($photoForm->isSubmitted()) {
            $activeTab = 'foto';
            if ($photoForm->isValid()) {
                /** @var UploadedFile|null $file */
                $file = $photoForm->get('avatarFile')->getData();
                if ($file instanceof UploadedFile) {
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    $oldPath = $user->getAvatarPath();
                    if ($oldPath !== null && $oldPath !== '') {
                        $oldFull = realpath($projectDir.'/'.$oldPath);
                        $baseDir = realpath($uploadDir);
                        if ($oldFull !== false && $baseDir !== false && str_starts_with($oldFull, $baseDir) && is_file($oldFull)) {
                            @unlink($oldFull);
                        }
                    }

                    $filename = sprintf('avatar_%d_%s.%s', $user->getId(), bin2hex(random_bytes(6)), $file->guessExtension() ?: 'png');
                    $file->move($uploadDir, $filename);
                    $user->setAvatarPath('var/uploads/avatars/'.$filename);
                    $em->flush();

                    $auditLogger->log('UPDATE', 'Mi Perfil', 'Actualizó su foto de perfil.', 'User', (string) $user->getId());
                    $this->addFlash('success', 'Foto de perfil actualizada correctamente.');
                }

                return $this->redirectToRoute('app_profile', ['tab' => 'foto']);
            }
        }

        $passwordForm->handleRequest($request);
        if ($passwordForm->isSubmitted()) {
            $activeTab = 'password';
            if ($passwordForm->isValid()) {
                $newPassword = (string) $passwordForm->get('newPassword')->getData();
                $user->setPassword($hasher->hashPassword($user, $newPassword));
                $em->flush();

                $auditLogger->log('UPDATE', 'Mi Perfil', 'Cambió su contraseña de acceso.', 'User', (string) $user->getId());
                $this->addFlash('success', 'Contraseña actualizada correctamente.');

                return $this->redirectToRoute('app_profile', ['tab' => 'password']);
            }
        }

        return $this->render('profile/index.html.twig', [
            'user' => $user,
            'activeTab' => $activeTab,
            'infoForm' => $infoForm,
            'photoForm' => $photoForm,
            'passwordForm' => $passwordForm,
        ]);
    }

    #[Route('/avatar/{id}', name: 'app_profile_avatar', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function avatar(
        User $user,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $relativePath = (string) $user->getAvatarPath();
        if ($relativePath === '') {
            throw $this->createNotFoundException('Sin foto de perfil.');
        }

        $baseDir = realpath($projectDir.'/var/uploads/avatars');
        $fullPath = realpath($projectDir.'/'.$relativePath);
        if ($baseDir === false || $fullPath === false || !str_starts_with($fullPath, $baseDir) || !is_file($fullPath)) {
            throw $this->createNotFoundException('Foto de perfil no disponible.');
        }

        return (new BinaryFileResponse($fullPath))
            ->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, basename($fullPath));
    }

    #[Route('/foto/eliminar', name: 'app_profile_photo_delete', methods: ['POST'])]
    public function deletePhoto(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
        #[Autowire('%kernel.project_dir%/var/uploads/avatars')] string $uploadDir,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$this->isCsrfTokenValid('delete_profile_photo_'.$user->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token de seguridad inválido.');

            return $this->redirectToRoute('app_profile', ['tab' => 'foto']);
        }

        $oldPath = $user->getAvatarPath();
        if ($oldPath !== null && $oldPath !== '') {
            $oldFull = realpath($projectDir.'/'.$oldPath);
            $baseDir = realpath($uploadDir);
            if ($oldFull !== false && $baseDir !== false && str_starts_with($oldFull, $baseDir) && is_file($oldFull)) {
                @unlink($oldFull);
            }
        }

        $user->setAvatarPath(null);
        $em->flush();

        $auditLogger->log('UPDATE', 'Mi Perfil', 'Eliminó su foto de perfil.', 'User', (string) $user->getId());
        $this->addFlash('success', 'Foto de perfil eliminada.');

        return $this->redirectToRoute('app_profile', ['tab' => 'foto']);
    }
}
