import { Controller } from '@hotwired/stimulus';
import $ from 'jquery';

export default class extends Controller {
    static targets = ['modal', 'title', 'body'];

    async open(event) {
        event.preventDefault();

        const trigger = event.currentTarget;
        const url = trigger.dataset.modalUrl || trigger.getAttribute('href');
        const title = trigger.dataset.modalTitle || 'Formulario';

        if (!url || !this.hasModalTarget || !this.hasBodyTarget) {
            return;
        }

        if (this.hasTitleTarget) {
            this.titleTarget.textContent = title;
        }

        this.bodyTarget.innerHTML = '<div class="text-center text-muted py-4">Cargando...</div>';
        $(this.modalTarget).modal('show');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            this.bodyTarget.innerHTML = await response.text();
        } catch {
            this.bodyTarget.innerHTML =
                '<div class="alert alert-danger mb-0">No se pudo cargar el formulario.</div>';
        }
    }

    async submit(event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !this.bodyTarget.contains(form)) {
            return;
        }

        event.preventDefault();

        const submitButton = form.querySelector('[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: form.method || 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                const data = await response.json();
                if (data.success) {
                    $(this.modalTarget).modal('hide');
                    window.location.href = data.redirect || window.location.href;
                    return;
                }
            }

            this.bodyTarget.innerHTML = await response.text();
        } catch {
            this.bodyTarget.innerHTML =
                '<div class="alert alert-danger mb-0">Ocurrió un error al guardar los datos.</div>';
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
            }
        }
    }
}
