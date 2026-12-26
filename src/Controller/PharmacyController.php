<?php

namespace App\Controller;

use App\Entity\PharmacyBatch;
use App\Entity\PharmacyItem;
use App\Entity\PharmacyMovement;
use App\Entity\User;
use App\Form\PharmacyBatchType;
use App\Form\PharmacyDispenseType;
use App\Form\PharmacyItemType;
use App\Form\PharmacyPurchaseType;
use App\Repository\PharmacyBatchRepository;
use App\Repository\PharmacyItemRepository;
use App\Repository\PharmacyMovementRepository;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/farmacia')]
#[IsGranted('ROLE_USER')]
final class PharmacyController extends AbstractController
{
    #[Route('/catalogo', name: 'app_pharmacy_catalog', methods: ['GET'])]
    public function catalog(Request $request, PharmacyItemRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('pharmacy/catalog.html.twig', [
            'items' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/catalogo/nuevo', name: 'app_pharmacy_catalog_new', methods: ['GET', 'POST'])]
    public function newItem(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $item = new PharmacyItem();
        $form = $this->createForm(PharmacyItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Farmacia',
                sprintf('Registró producto %s (%s).', $item->getCode(), $item->getName()),
                'PharmacyItem',
                (string) $item->getId(),
            );

            $this->addFlash('success', sprintf('Producto %s registrado en catálogo.', $item->getName()));

            return $this->redirectOrJson($request, 'app_pharmacy_catalog');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'pharmacy/partials/item_form.html.twig',
            $this->generateUrl('app_pharmacy_catalog_new'),
            'Nuevo medicamento / insumo',
            'app_pharmacy_catalog',
        );
    }

    #[Route('/catalogo/{id}/editar', name: 'app_pharmacy_catalog_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editItem(
        PharmacyItem $item,
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $form = $this->createForm(PharmacyItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $auditLogger->log(
                'UPDATE',
                'Farmacia',
                sprintf('Actualizó producto %s (%s).', $item->getCode(), $item->getName()),
                'PharmacyItem',
                (string) $item->getId(),
            );

            $this->addFlash('success', sprintf('Producto %s actualizado.', $item->getName()));

            return $this->redirectOrJson($request, 'app_pharmacy_catalog');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'pharmacy/partials/item_form.html.twig',
            $this->generateUrl('app_pharmacy_catalog_edit', ['id' => $item->getId()]),
            sprintf('Editar producto (%s)', $item->getCode()),
            'app_pharmacy_catalog',
        );
    }

    #[Route('/lotes', name: 'app_pharmacy_batches', methods: ['GET'])]
    public function batches(Request $request, PharmacyBatchRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('pharmacy/batches.html.twig', [
            'batches' => $repository->search($search),
            'today' => new \DateTimeImmutable('today'),
            'soonLimit' => new \DateTimeImmutable('+60 days'),
            'search' => $search,
        ]);
    }

    #[Route('/lotes/nuevo', name: 'app_pharmacy_batch_new', methods: ['GET', 'POST'])]
    public function newBatch(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $batch = new PharmacyBatch();
        $form = $this->createForm(PharmacyBatchType::class, $batch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $item = $batch->getItem();
            if ($item !== null) {
                $item->setCurrentStock($item->getCurrentStock() + $batch->getQuantity());
                $movement = (new PharmacyMovement())
                    ->setMovementType('Ingreso lote')
                    ->setItem($item)
                    ->setSupplierName($batch->getSupplier())
                    ->setQuantity($batch->getQuantity())
                    ->setReference($batch->getBatchNumber())
                    ->setPerformedBy($this->getCurrentUserName());
                $em->persist($movement);
            }

            $em->persist($batch);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Farmacia',
                sprintf('Registró lote %s (%d uds) de %s.', $batch->getBatchNumber(), $batch->getQuantity(), $item?->getName() ?? ''),
                'PharmacyBatch',
                (string) $batch->getId(),
            );

            $this->addFlash('success', sprintf('Lote %s registrado y stock actualizado.', $batch->getBatchNumber()));

            return $this->redirectOrJson($request, 'app_pharmacy_batches');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'pharmacy/partials/batch_form.html.twig',
            $this->generateUrl('app_pharmacy_batch_new'),
            'Registrar lote y vencimiento',
            'app_pharmacy_batches',
        );
    }

    #[Route('/alertas', name: 'app_pharmacy_alerts', methods: ['GET'])]
    public function alerts(
        PharmacyItemRepository $itemRepository,
        PharmacyBatchRepository $batchRepository,
    ): Response {
        return $this->render('pharmacy/alerts.html.twig', [
            'lowStockItems' => $itemRepository->findLowStock(),
            'expiringBatches' => $batchRepository->findExpiringSoon(60),
            'today' => new \DateTimeImmutable('today'),
        ]);
    }

    #[Route('/kardex', name: 'app_pharmacy_kardex', methods: ['GET'])]
    public function kardex(Request $request, PharmacyMovementRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('pharmacy/kardex.html.twig', [
            'movements' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/dispensacion', name: 'app_pharmacy_dispense', methods: ['GET'])]
    public function dispense(Request $request, PharmacyMovementRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('pharmacy/dispense.html.twig', [
            'movements' => $repository->search($search, 'Dispensación'),
            'search' => $search,
        ]);
    }

    #[Route('/dispensacion/nueva', name: 'app_pharmacy_dispense_new', methods: ['GET', 'POST'])]
    public function newDispense(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $movement = (new PharmacyMovement())
            ->setMovementType('Dispensación')
            ->setPerformedBy($this->getCurrentUserName());

        $form = $this->createForm(PharmacyDispenseType::class, $movement);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $item = $movement->getItem();
            if ($item !== null && $movement->getQuantity() > $item->getCurrentStock()) {
                $form->get('quantity')->addError(new FormError(sprintf(
                    'Stock insuficiente (disponible: %d).',
                    $item->getCurrentStock()
                )));
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $item = $movement->getItem();
            if ($item !== null) {
                $item->setCurrentStock($item->getCurrentStock() - $movement->getQuantity());
            }

            $em->persist($movement);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Farmacia',
                sprintf('Dispensó %d uds de %s a %s.', $movement->getQuantity(), $item?->getName() ?? '', $movement->getPatient()?->getFullName() ?? ''),
                'PharmacyMovement',
                (string) $movement->getId(),
            );

            $this->addFlash('success', 'Dispensación registrada y stock descontado.');

            return $this->redirectOrJson($request, 'app_pharmacy_dispense');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'pharmacy/partials/dispense_form.html.twig',
            $this->generateUrl('app_pharmacy_dispense_new'),
            'Nueva dispensación',
            'app_pharmacy_dispense',
        );
    }

    #[Route('/compras', name: 'app_pharmacy_purchases', methods: ['GET'])]
    public function purchases(Request $request, PharmacyMovementRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('pharmacy/purchases.html.twig', [
            'movements' => $repository->search($search, 'Compra / Ingreso'),
            'search' => $search,
        ]);
    }

    #[Route('/compras/nueva', name: 'app_pharmacy_purchase_new', methods: ['GET', 'POST'])]
    public function newPurchase(
        Request $request,
        EntityManagerInterface $em,
        AuditLogger $auditLogger,
    ): Response {
        $movement = (new PharmacyMovement())
            ->setMovementType('Compra / Ingreso')
            ->setPerformedBy($this->getCurrentUserName());

        $form = $this->createForm(PharmacyPurchaseType::class, $movement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $item = $movement->getItem();
            if ($item !== null) {
                $item->setCurrentStock($item->getCurrentStock() + $movement->getQuantity());
            }

            $em->persist($movement);
            $em->flush();

            $auditLogger->log(
                'CREATE',
                'Farmacia',
                sprintf('Registró compra de %d uds de %s (%s).', $movement->getQuantity(), $item?->getName() ?? '', $movement->getSupplierName() ?? ''),
                'PharmacyMovement',
                (string) $movement->getId(),
            );

            $this->addFlash('success', 'Compra registrada y stock incrementado.');

            return $this->redirectOrJson($request, 'app_pharmacy_purchases');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'pharmacy/partials/purchase_form.html.twig',
            $this->generateUrl('app_pharmacy_purchase_new'),
            'Registrar compra a proveedor',
            'app_pharmacy_purchases',
        );
    }

    private function getCurrentUserName(): string
    {
        $user = $this->getUser();
        if ($user instanceof User && $user->getFullName()) {
            return $user->getFullName();
        }

        return $user?->getUserIdentifier() ?? 'Farmacia';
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

        return $this->render('pharmacy/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
