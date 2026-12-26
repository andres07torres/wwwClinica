import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['sidebar', 'backdrop', 'toggle'];

    toggle() {
        if (!this.hasSidebarTarget) {
            return;
        }

        const isOpen = this.sidebarTarget.classList.toggle('is-open');
        this.syncState(isOpen);
    }

    close() {
        if (this.hasSidebarTarget) {
            this.sidebarTarget.classList.remove('is-open');
        }
        this.syncState(false);
    }

    syncState(isOpen) {
        if (this.hasBackdropTarget) {
            this.backdropTarget.classList.toggle('d-none', !isOpen);
        }
        if (this.hasToggleTarget) {
            this.toggleTarget.classList.toggle('is-active', isOpen);
            this.toggleTarget.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }
}
