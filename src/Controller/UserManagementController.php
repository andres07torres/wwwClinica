<?php

namespace App\Controller;

use App\Entity\RoleProfile;
use App\Entity\User;
use App\Form\RbacUserType;
use App\Form\RoleProfileType;
use App\Repository\RoleProfileRepository;
use App\Repository\UserRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/usuarios')]
#[IsGranted('ROLE_ADMIN')]
final class UserManagementController extends AbstractController
{
    #[Route('', name: 'app_rbac_users', methods: ['GET'])]
    public function users(Request $request, UserRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('rbac/users.html.twig', [
            'users' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/nuevo', name: 'app_rbac_user_new', methods: ['GET', 'POST'])]
    public function newUser(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $user = new User();
        $form = $this->createForm(RbacUserType::class, $user, ['is_edit' => false]);
        $form->handleRequest($request);

        $plainPassword = (string) $form->get('plainPassword')->getData();
        if ($form->isSubmitted() && $plainPassword === '') {
            $form->get('plainPassword')->addError(new FormError('Ingrese una contraseña inicial.'));
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $plainPassword));
            $em->persist($user);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Usuarios (RBAC)',
                sprintf('Creó el usuario %s (%s) con roles: %s.', $user->getFullName(), $user->getEmail(), implode(', ', $user->getRoles())),
                'User',
                (string) $user->getId(),
            );

            $this->addFlash('success', sprintf('Usuario %s creado correctamente.', $user->getEmail()));

            return $this->redirectOrJson($request, 'app_rbac_users');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'rbac/partials/user_form.html.twig',
            $this->generateUrl('app_rbac_user_new'),
            'Nuevo usuario',
            'app_rbac_users',
        );
    }

    #[Route('/{id}/editar', name: 'app_rbac_user_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editUser(
        User $user,
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(RbacUserType::class, $user, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = (string) $form->get('plainPassword')->getData();
            if ($plainPassword !== '') {
                $user->setPassword($hasher->hashPassword($user, $plainPassword));
            }
            $em->flush();

            $auditLogger->log(
                'ROLE_CHANGE',
                'Usuarios (RBAC)',
                sprintf('Actualizó usuario %s (%s). Roles: %s. Activo: %s.', $user->getFullName(), $user->getEmail(), implode(', ', $user->getRoles()), $user->isActive() ? 'Sí' : 'No'),
                'User',
                (string) $user->getId(),
            );

            $this->addFlash('success', sprintf('Usuario %s actualizado correctamente.', $user->getEmail()));

            return $this->redirectOrJson($request, 'app_rbac_users');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'rbac/partials/user_form.html.twig',
            $this->generateUrl('app_rbac_user_edit', ['id' => $user->getId()]),
            sprintf('Editar usuario (%s)', $user->getFullName()),
            'app_rbac_users',
        );
    }

    #[Route('/roles', name: 'app_rbac_roles', methods: ['GET'])]
    public function roles(Request $request, RoleProfileRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('rbac/roles.html.twig', [
            'roles' => $repository->search($search),
            'moduleLabels' => array_flip(RoleProfileType::AVAILABLE_MODULES),
            'search' => $search,
        ]);
    }

    #[Route('/roles/nuevo', name: 'app_rbac_role_new', methods: ['GET', 'POST'])]
    public function newRole(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $role = new RoleProfile();
        $form = $this->createForm(RoleProfileType::class, $role);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($role);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Roles (RBAC)',
                sprintf('Creó el rol %s (%s) con %d permisos.', $role->getName(), $role->getCode(), count($role->getPermissions())),
                'RoleProfile',
                (string) $role->getId(),
            );

            $this->addFlash('success', sprintf('Rol %s creado correctamente.', $role->getCode()));

            return $this->redirectOrJson($request, 'app_rbac_roles');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'rbac/partials/role_form.html.twig',
            $this->generateUrl('app_rbac_role_new'),
            'Nuevo rol / perfil',
            'app_rbac_roles',
        );
    }

    #[Route('/roles/{id}/editar', name: 'app_rbac_role_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editRole(
        RoleProfile $role,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(RoleProfileType::class, $role);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $auditLogger->log(
                'UPDATE',
                'Roles (RBAC)',
                sprintf('Actualizó permisos del rol %s (%s).', $role->getName(), $role->getCode()),
                'RoleProfile',
                (string) $role->getId(),
            );

            $this->addFlash('success', sprintf('Rol %s actualizado.', $role->getCode()));

            return $this->redirectOrJson($request, 'app_rbac_roles');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'rbac/partials/role_form.html.twig',
            $this->generateUrl('app_rbac_role_edit', ['id' => $role->getId()]),
            sprintf('Editar rol (%s)', $role->getCode()),
            'app_rbac_roles',
        );
    }

    #[Route('/permisos', name: 'app_rbac_permissions', methods: ['GET'])]
    public function permissions(RoleProfileRepository $repository): Response
    {
        return $this->render('rbac/permissions.html.twig', [
            'roles' => $repository->search(),
            'modules' => RoleProfileType::AVAILABLE_MODULES,
        ]);
    }

    private function redirectOrJson(Request $request, string $route): Response
    {
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'success' => true,
                'redirect' => $this->generateUrl($route),
            ]);
        }

        return $this->redirectToRoute($route);
    }

    private function renderFormResponse(
        Request $request,
        FormInterface $form,
        string $modalTemplate,
        string $formAction,
        string $pageTitle,
        string $backRoute,
    ): Response {
        if ($request->isXmlHttpRequest()) {
            $status = $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK;

            return $this->render($modalTemplate, [
                'form' => $form,
                'formAction' => $formAction,
                'backRoute' => $backRoute,
                'isModal' => true,
            ], new Response(status: $status));
        }

        return $this->render('rbac/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
