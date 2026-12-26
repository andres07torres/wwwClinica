<?php

namespace App\Controller;

use App\Entity\ClinicalScale;
use App\Entity\FluidBalance;
use App\Entity\MedicationAdministration;
use App\Entity\NursingEvolution;
use App\Entity\User;
use App\Entity\VitalSign;
use App\Form\ClinicalScaleType;
use App\Form\FluidBalanceType;
use App\Form\MedicationAdministrationType;
use App\Form\NursingEvolutionType;
use App\Form\VitalSignType;
use App\Repository\ClinicalScaleRepository;
use App\Repository\FluidBalanceRepository;
use App\Repository\MedicationAdministrationRepository;
use App\Repository\NursingEvolutionRepository;
use App\Repository\VitalSignRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/enfermeria')]
#[IsGranted('ROLE_USER')]
final class NursingController extends AbstractController
{
    #[Route('/signos-vitales', name: 'app_nursing_vitals', methods: ['GET'])]
    public function vitals(Request $request, VitalSignRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('nursing/vitals.html.twig', [
            'vitals' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/signos-vitales/nuevo', name: 'app_nursing_vitals_new', methods: ['GET', 'POST'])]
    public function newVital(Request $request, EntityManagerInterface $em): Response
    {
        $vital = new VitalSign();
        $vital->setRecordedBy($this->getCurrentUserName());

        $form = $this->createForm(VitalSignType::class, $vital);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($vital);
            $em->flush();

            $this->addFlash('success', 'Signos vitales y triaje registrados correctamente.');

            return $this->redirectOrJson($request, 'app_nursing_vitals');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'nursing/partials/vitals_form.html.twig',
            $this->generateUrl('app_nursing_vitals_new'),
            'Registrar signos vitales y triaje',
            'app_nursing_vitals',
        );
    }

    #[Route('/escalas', name: 'app_nursing_scales', methods: ['GET'])]
    public function scales(Request $request, ClinicalScaleRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('nursing/scales.html.twig', [
            'scales' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/escalas/nueva', name: 'app_nursing_scales_new', methods: ['GET', 'POST'])]
    public function newScale(Request $request, EntityManagerInterface $em): Response
    {
        $scale = new ClinicalScale();
        $scale->setRecordedBy($this->getCurrentUserName());

        $form = $this->createForm(ClinicalScaleType::class, $scale);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($scale);
            $em->flush();

            $this->addFlash('success', 'Escala clínica registrada correctamente.');

            return $this->redirectOrJson($request, 'app_nursing_scales');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'nursing/partials/scale_form.html.twig',
            $this->generateUrl('app_nursing_scales_new'),
            'Registrar escala clínica',
            'app_nursing_scales',
        );
    }

    #[Route('/evolucion', name: 'app_nursing_evolution', methods: ['GET'])]
    public function evolution(Request $request, NursingEvolutionRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('nursing/evolution.html.twig', [
            'evolutions' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/evolucion/nueva', name: 'app_nursing_evolution_new', methods: ['GET', 'POST'])]
    public function newEvolution(Request $request, EntityManagerInterface $em): Response
    {
        $evolution = new NursingEvolution();
        $evolution->setRecordedBy($this->getCurrentUserName());

        $form = $this->createForm(NursingEvolutionType::class, $evolution);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($evolution);
            $em->flush();

            $this->addFlash('success', 'Evolución de enfermería guardada correctamente.');

            return $this->redirectOrJson($request, 'app_nursing_evolution');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'nursing/partials/evolution_form.html.twig',
            $this->generateUrl('app_nursing_evolution_new'),
            'Nueva evolución de enfermería',
            'app_nursing_evolution',
        );
    }

    #[Route('/mar', name: 'app_nursing_mar', methods: ['GET'])]
    public function mar(Request $request, MedicationAdministrationRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('nursing/mar.html.twig', [
            'records' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/mar/nuevo', name: 'app_nursing_mar_new', methods: ['GET', 'POST'])]
    public function newMar(Request $request, EntityManagerInterface $em): Response
    {
        $mar = new MedicationAdministration();
        $mar->setAdministeredBy($this->getCurrentUserName());

        $form = $this->createForm(MedicationAdministrationType::class, $mar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($mar);
            $em->flush();

            $this->addFlash('success', 'Administración de medicamento (MAR) registrada.');

            return $this->redirectOrJson($request, 'app_nursing_mar');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'nursing/partials/mar_form.html.twig',
            $this->generateUrl('app_nursing_mar_new'),
            'Registrar administración (MAR)',
            'app_nursing_mar',
        );
    }

    #[Route('/balance-hidrico', name: 'app_nursing_fluid_balance', methods: ['GET'])]
    public function fluidBalance(Request $request, FluidBalanceRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('nursing/fluid_balance.html.twig', [
            'balances' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/balance-hidrico/nuevo', name: 'app_nursing_fluid_balance_new', methods: ['GET', 'POST'])]
    public function newFluidBalance(Request $request, EntityManagerInterface $em): Response
    {
        $balance = new FluidBalance();
        $balance->setRecordedBy($this->getCurrentUserName());

        $form = $this->createForm(FluidBalanceType::class, $balance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($balance);
            $em->flush();

            $this->addFlash('success', 'Balance hídrico registrado correctamente.');

            return $this->redirectOrJson($request, 'app_nursing_fluid_balance');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'nursing/partials/fluid_form.html.twig',
            $this->generateUrl('app_nursing_fluid_balance_new'),
            'Registrar balance hídrico',
            'app_nursing_fluid_balance',
        );
    }

    private function getCurrentUserName(): string
    {
        $user = $this->getUser();
        if ($user instanceof User && $user->getFullName()) {
            return $user->getFullName();
        }

        return $user?->getUserIdentifier() ?? 'Enfermería';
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

        return $this->render('nursing/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
