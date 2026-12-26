<?php

namespace App\Controller;

use App\Repository\AuditLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/auditoria')]
#[IsGranted('ROLE_ADMIN')]
final class AuditController extends AbstractController
{
    #[Route('/accesos-hce', name: 'app_audit_hce', methods: ['GET'])]
    public function hceAccess(Request $request, AuditLogRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('audit/hce_access.html.twig', [
            'logs' => $repository->search($search, 'ACCESS_HCE'),
            'search' => $search,
        ]);
    }

    #[Route('/cambios', name: 'app_audit_changes', methods: ['GET'])]
    public function changes(Request $request, AuditLogRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('audit/changes.html.twig', [
            'logs' => $repository->search($search),
            'search' => $search,
        ]);
    }
}
