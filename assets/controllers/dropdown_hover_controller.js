import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle', 'menu'];

    disconnect() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
        }
    }

    open() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
            this.closeTimer = null;
        }

        this.element.classList.add('show');
        if (this.hasMenuTarget) {
            this.menuTarget.classList.add('show');
        }
        if (this.hasToggleTarget) {
            this.toggleTarget.setAttribute('aria-expanded', 'true');
        }
    }

    scheduleClose() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
        }

        this.closeTimer = setTimeout(() => {
            this.element.classList.remove('show');
            if (this.hasMenuTarget) {
                this.menuTarget.classList.remove('show');
            }
            if (this.hasToggleTarget) {
                this.toggleTarget.setAttribute('aria-expanded', 'false');
            }
        }, 150);
    }
}
