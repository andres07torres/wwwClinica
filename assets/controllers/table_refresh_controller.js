import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['container', 'icon', 'button'];

    async refresh(event) {
        if (event) {
            event.preventDefault();
        }

        if (!this.hasContainerTarget) {
            return;
        }

        if (this.hasIconTarget) {
            this.iconTarget.classList.add('is-spinning');
        }
        if (this.hasButtonTarget) {
            this.buttonTarget.disabled = true;
        }

        try {
            const response = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const freshContainer = doc.querySelector('[data-table-refresh-target="container"]');

            if (freshContainer) {
                this.containerTarget.innerHTML = freshContainer.innerHTML;
            }
        } finally {
            if (this.hasIconTarget) {
                this.iconTarget.classList.remove('is-spinning');
            }
            if (this.hasButtonTarget) {
                this.buttonTarget.disabled = false;
            }
        }
    }
}
