import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['sidebar', 'backdrop'];

    toggle() {
        if (!this.hasSidebarTarget) {
            return;
        }

        const isOpen = this.sidebarTarget.classList.toggle('is-open');
        if (this.hasBackdropTarget) {
            this.backdropTarget.classList.toggle('d-none', !isOpen);
        }
    }

    close() {
        if (this.hasSidebarTarget) {
            this.sidebarTarget.classList.remove('is-open');
        }
        if (this.hasBackdropTarget) {
            this.backdropTarget.classList.add('d-none');
        }
    }
}
