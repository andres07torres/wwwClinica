<?php

namespace App\Controller;

use App\Entity\BillingPayment;
use App\Entity\BillingTariff;
use App\Entity\CashRegisterClose;
use App\Entity\CreditNote;
use App\Entity\ElectronicInvoice;
use App\Entity\PaymentMethodConfig;
use App\Entity\User;
use App\Form\BillingPaymentType;
use App\Form\BillingTariffType;
use App\Form\CashRegisterCloseType;
use App\Form\CreditNoteType;
use App\Form\ElectronicInvoiceType;
use App\Form\PaymentMethodConfigType;
use App\Repository\BillingPaymentRepository;
use App\Repository\BillingTariffRepository;
use App\Repository\CashRegisterCloseRepository;
use App\Repository\CreditNoteRepository;
use App\Repository\ElectronicInvoiceRepository;
use App\Repository\PaymentMethodConfigRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/facturacion')]
#[IsGranted('ROLE_USER')]
final class BillingController extends AbstractController
{
    #[Route('/tarifarios', name: 'app_billing_tariffs', methods: ['GET'])]
    public function tariffs(Request $request, BillingTariffRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/tariffs.html.twig', [
            'tariffs' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/tarifarios/nuevo', name: 'app_billing_tariffs_new', methods: ['GET', 'POST'])]
    public function newTariff(Request $request, EntityManagerInterface $em): Response
    {
        $tariff = new BillingTariff();
        $form = $this->createForm(BillingTariffType::class, $tariff);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($tariff);
            $em->flush();

            $this->addFlash('success', sprintf('Tarifario %s registrado correctamente.', $tariff->getCode()));

            return $this->redirectOrJson($request, 'app_billing_tariffs');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/tariff_form.html.twig',
            $this->generateUrl('app_billing_tariffs_new'),
            'Nuevo tarifario',
            'app_billing_tariffs',
        );
    }

    #[Route('/cobros', name: 'app_billing_payments', methods: ['GET'])]
    public function payments(Request $request, BillingPaymentRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/payments.html.twig', [
            'payments' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/cobros/nuevo', name: 'app_billing_payments_new', methods: ['GET', 'POST'])]
    public function newPayment(
        Request $request,
        BillingPaymentRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $payment = new BillingPayment();
        $payment->setCashierName($this->getCurrentUserName());

        $form = $this->createForm(BillingPaymentType::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $payment->setReceiptNumber($repository->generateNextCode());
            $em->persist($payment);
            $em->flush();

            $this->addFlash('success', sprintf('Cobro %s registrado correctamente.', $payment->getReceiptNumber()));

            return $this->redirectOrJson($request, 'app_billing_payments');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/payment_form.html.twig',
            $this->generateUrl('app_billing_payments_new'),
            'Registrar cobro / copago',
            'app_billing_payments',
        );
    }

    #[Route('/cobros/{id}/ticket', name: 'app_billing_payment_ticket', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function printPaymentTicket(BillingPayment $payment, Request $request): Response
    {
        $width = $request->query->get('width') === '58' ? '58' : '80';

        return $this->render('billing/payment_ticket.html.twig', [
            'payment' => $payment,
            'width' => $width,
        ]);
    }

    #[Route('/facturas', name: 'app_billing_invoices', methods: ['GET'])]
    public function invoices(Request $request, ElectronicInvoiceRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/invoices.html.twig', [
            'invoices' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/facturas/nueva', name: 'app_billing_invoices_new', methods: ['GET', 'POST'])]
    public function newInvoice(
        Request $request,
        ElectronicInvoiceRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $invoice = new ElectronicInvoice();
        $form = $this->createForm(ElectronicInvoiceType::class, $invoice);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $invoice->setInvoiceNumber($repository->generateNextNumber());
            $invoice->setTotal((float) $invoice->getSubtotal() + $invoice->getTaxAmount());
            $invoice->setAuthorizationKey(strtoupper(bin2hex(random_bytes(16))));

            $em->persist($invoice);
            $em->flush();

            $this->addFlash('success', sprintf('Factura electrónica %s emitida y autorizada.', $invoice->getInvoiceNumber()));

            return $this->redirectOrJson($request, 'app_billing_invoices');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/invoice_form.html.twig',
            $this->generateUrl('app_billing_invoices_new'),
            'Emitir factura electrónica',
            'app_billing_invoices',
        );
    }

    #[Route('/facturas/{id}/imprimir', name: 'app_billing_invoice_print', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function printInvoice(ElectronicInvoice $invoice): Response
    {
        return $this->render('billing/invoice_print.html.twig', [
            'invoice' => $invoice,
        ]);
    }

    #[Route('/medios-pago', name: 'app_billing_methods', methods: ['GET'])]
    public function paymentMethods(Request $request, PaymentMethodConfigRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/methods.html.twig', [
            'methods' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/medios-pago/nuevo', name: 'app_billing_methods_new', methods: ['GET', 'POST'])]
    public function newPaymentMethod(Request $request, EntityManagerInterface $em): Response
    {
        $method = new PaymentMethodConfig();
        $form = $this->createForm(PaymentMethodConfigType::class, $method);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($method);
            $em->flush();

            $this->addFlash('success', sprintf('Medio de pago "%s" agregado.', $method->getName()));

            return $this->redirectOrJson($request, 'app_billing_methods');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/method_form.html.twig',
            $this->generateUrl('app_billing_methods_new'),
            'Nuevo medio de pago',
            'app_billing_methods',
        );
    }

    #[Route('/cierre-caja', name: 'app_billing_cash_close', methods: ['GET'])]
    public function cashClose(Request $request, CashRegisterCloseRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/cash_close.html.twig', [
            'closes' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/cierre-caja/nuevo', name: 'app_billing_cash_close_new', methods: ['GET', 'POST'])]
    public function newCashClose(
        Request $request,
        CashRegisterCloseRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $close = new CashRegisterClose();
        $close->setClosedBy($this->getCurrentUserName());

        $form = $this->createForm(CashRegisterCloseType::class, $close);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $close->setCloseCode($repository->generateNextCode());
            $em->persist($close);
            $em->flush();

            $this->addFlash('success', sprintf('Cierre de caja %s registrado.', $close->getCloseCode()));

            return $this->redirectOrJson($request, 'app_billing_cash_close');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/cash_close_form.html.twig',
            $this->generateUrl('app_billing_cash_close_new'),
            'Registrar cierre de caja',
            'app_billing_cash_close',
        );
    }

    #[Route('/notas-credito', name: 'app_billing_credit_notes', methods: ['GET'])]
    public function creditNotes(Request $request, CreditNoteRepository $repository): Response
    {
        $search = trim((string) $request->query->get('q', ''));

        return $this->render('billing/credit_notes.html.twig', [
            'creditNotes' => $repository->search($search),
            'search' => $search,
        ]);
    }

    #[Route('/notas-credito/nueva', name: 'app_billing_credit_notes_new', methods: ['GET', 'POST'])]
    public function newCreditNote(
        Request $request,
        CreditNoteRepository $repository,
        EntityManagerInterface $em,
    ): Response {
        $note = new CreditNote();
        $note->setIssuedBy($this->getCurrentUserName());

        $form = $this->createForm(CreditNoteType::class, $note);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $note->setCreditNoteNumber($repository->generateNextCode());
            $em->persist($note);
            $em->flush();

            $this->addFlash('success', sprintf('Nota de crédito %s emitida.', $note->getCreditNoteNumber()));

            return $this->redirectOrJson($request, 'app_billing_credit_notes');
        }

        return $this->renderFormResponse(
            $request,
            $form,
            'billing/partials/credit_note_form.html.twig',
            $this->generateUrl('app_billing_credit_notes_new'),
            'Nueva nota de crédito',
            'app_billing_credit_notes',
        );
    }

    private function getCurrentUserName(): string
    {
        $user = $this->getUser();
        if ($user instanceof User && $user->getFullName()) {
            return $user->getFullName();
        }

        return $user?->getUserIdentifier() ?? 'Caja';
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

        return $this->render('billing/form_page.html.twig', [
            'form' => $form,
            'formTemplate' => $modalTemplate,
            'formAction' => $formAction,
            'pageTitle' => $pageTitle,
            'backRoute' => $backRoute,
        ]);
    }
}
