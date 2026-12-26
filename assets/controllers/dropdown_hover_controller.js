import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle', 'menu'];

    connect() {
        this.handleOutsideClickBound = this.handleOutsideClick.bind(this);
        document.addEventListener('click', this.handleOutsideClickBound);
    }

    disconnect() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
        }
        document.removeEventListener('click', this.handleOutsideClickBound);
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

    toggleClick(event) {
        event.preventDefault();
        if (this.element.classList.contains('show')) {
            this.closeNow();
        } else {
            this.open();
        }
    }

    scheduleClose() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
        }

        this.closeTimer = setTimeout(() => this.closeNow(), 150);
    }

    closeNow() {
        this.element.classList.remove('show');
        if (this.hasMenuTarget) {
            this.menuTarget.classList.remove('show');
        }
        if (this.hasToggleTarget) {
            this.toggleTarget.setAttribute('aria-expanded', 'false');
        }
    }

    handleOutsideClick(event) {
        if (!this.element.contains(event.target)) {
            this.closeNow();
        }
    }
}
