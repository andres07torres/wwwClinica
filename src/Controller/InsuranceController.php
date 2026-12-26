<?php

namespace App\Controller;

use App\Entity\InsuranceAuthorization;
use App\Entity\InsuranceEligibility;
use App\Entity\InsuranceGlosa;
use App\Entity\InsurancePlan;
use App\Entity\InsuranceSettlement;
use App\Entity\User;
use App\Form\InsuranceAuthorizationType;
use App\Form\InsuranceEligibilityType;
use App\Form\InsuranceGlosaType;
use App\Form\InsurancePlanType;
use App\Form\InsuranceSettlementType;
use App\Repository\InsuranceAuthorizationRepository;
use App\Repository\InsuranceEligibilityRepository;
use App\Repository\InsuranceGlosaRepository;
use App\Repository\InsurancePlanRepository;
use App\Repository\InsuranceSettlementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/seguros')]
#[IsGranted('ROLE_USER')]
final class InsuranceController extends AbstractController
{
    #[Route('/aseguradoras', name: 'app_insurance_plans', methods: ['GET'])]
    public function plans(Request $request, InsurancePlanRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('insurance/plans.html.twig', [
            'plans' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/aseguradoras/nuevo', name: 'app_insurance_plans_new', methods: ['GET', 'POST'])]
    public function newPlan(Request $request, EntityManagerInterface $em): Response
    {
        $plan = new InsurancePlan();
        $form = $this->createForm(InsurancePlanType::class, $plan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($plan);
            $em->flush();

            $this->addFlash('success', sprintf('Plan %s (%s) registrado correctamente.', $plan->getPlanName(), $plan->getInsurerName()));

            return $this->redirectOrJson($request, 'app_insurance_plans');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'insurance/partials/plan_form.html.twig',
            $this->generateUrl('app_insurance_plans_new'),
            'Nueva aseguradora / plan',
            'app_insurance_plans',
        );
    }

    #[Route('/elegibilidad', name: 'app_insurance_eligibility', methods: ['GET'])]
    public function eligibility(Request $request, InsuranceEligibilityRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('insurance/eligibility.html.twig', [
            'eligibilities' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/elegibilidad/nueva', name: 'app_insurance_eligibility_new', methods: ['GET', 'POST'])]
    public function newEligibility(Request $request, EntityManagerInterface $em): Response
    {
        $eligibility = new InsuranceEligibility();
        $eligibility->setVerifiedBy($this->getCurrentUserName());

        $form = $this->createForm(InsuranceEligibilityType::class, $eligibility);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($eligibility);
            $em->flush();

            $this->addFlash('success', 'Elegibilidad de cobertura verificada y registrada.');

            return $this->redirectOrJson($request, 'app_insurance_eligibility');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'insurance/partials/eligibility_form.html.twig',
            $this->generateUrl('app_insurance_eligibility_new'),
            'Verificar elegibilidad',
            'app_insurance_eligibility',
        );
    }

    #[Route('/autorizaciones', name: 'app_insurance_authorizations', methods: ['GET'])]
    public function authorizations(Request $request, InsuranceAuthorizationRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('insurance/authorizations.html.twig', [
            'authorizations' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/autorizaciones/nueva', name: 'app_insurance_authorizations_new', methods: ['GET', 'POST'])]
    public function newAuthorization(
        Request $request,
        InsuranceAuthorizationRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $auth = new InsuranceAuthorization();
        $auth->setRequestedBy($this->getCurrentUserName());

        $form = $this->createForm(InsuranceAuthorizationType::class, $auth);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $auth->setAuthCode($repository->generateNextCode());
            $em->persist($auth);
            $em->flush();

            $this->addFlash('success', sprintf('Autorización previa %s registrada.', $auth->getAuthCode()));

            return $this->redirectOrJson($request, 'app_insurance_authorizations');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'insurance/partials/authorization_form.html.twig',
            $this->generateUrl('app_insurance_authorizations_new'),
            'Nueva autorización previa',
            'app_insurance_authorizations',
        );
    }

    #[Route('/liquidaciones', name: 'app_insurance_settlements', methods: ['GET'])]
    public function settlements(Request $request, InsuranceSettlementRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('insurance/settlements.html.twig', [
            'settlements' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/liquidaciones/nueva', name: 'app_insurance_settlements_new', methods: ['GET', 'POST'])]
    public function newSettlement(
        Request $request,
        InsuranceSettlementRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $settlement = new InsuranceSettlement();
        $settlement->setCreatedBy($this->getCurrentUserName());

        $form = $this->createForm(InsuranceSettlementType::class, $settlement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $settlement->setSettlementCode($repository->generateNextCode());
            $em->persist($settlement);
            $em->flush();

            $this->addFlash('success', sprintf('Liquidación %s generada correctamente.', $settlement->getSettlementCode()));

            return $this->redirectOrJson($request, 'app_insurance_settlements');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'insurance/partials/settlement_form.html.twig',
            $this->generateUrl('app_insurance_settlements_new'),
            'Nueva liquidación',
            'app_insurance_settlements',
        );
    }

    #[Route('/glosas', name: 'app_insurance_glosas', methods: ['GET'])]
    public function glosas(Request $request, InsuranceGlosaRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('insurance/glosas.html.twig', [
            'glosas' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/glosas/nueva', name: 'app_insurance_glosas_new', methods: ['GET', 'POST'])]
    public function newGlosa(
        Request $request,
        InsuranceGlosaRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $glosa = new InsuranceGlosa();
        $glosa->setCreatedBy($this->getCurrentUserName());

        $form = $this->createForm(InsuranceGlosaType::class, $glosa);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $glosa->setGlosaCode($repository->generateNextCode());
            $em->persist($glosa);
            $em->flush();

            $this->addFlash('success', sprintf('Glosa %s registrada.', $glosa->getGlosaCode()));

            return $this->redirectOrJson($request, 'app_insurance_glosas');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'insurance/partials/glosa_form.html.twig',
            $this->generateUrl('app_insurance_glosas_new'),
            'Registrar glosa / objeción',
            'app_insurance_glosas',
        );
    }

    private function getCurrentUserName(): string
    {
        $user = $this->getUser();
        if ($user instanceof User && $user->getFullName()) {
            return $user->getFullName();
        }

        return $user?->getUserIdentifier() ?? 'Seguros';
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

        return $this->render('insurance/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
