import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['toggle', 'menu'];

    connect() {
        this.hoverMedia = window.matchMedia('(hover: hover) and (pointer: fine)');
        this.handleOutsideClickBound = this.handleOutsideClick.bind(this);
        this.handleTouchStartBound = this.handleTouchStart.bind(this);
        this.handleMouseEnterBound = this.open.bind(this);
        this.handleMouseLeaveBound = this.scheduleClose.bind(this);

        document.addEventListener('click', this.handleOutsideClickBound);
        document.addEventListener('touchstart', this.handleTouchStartBound, { passive: true });

        if (this.hoverMedia.matches) {
            this.element.addEventListener('mouseenter', this.handleMouseEnterBound);
            this.element.addEventListener('mouseleave', this.handleMouseLeaveBound);
        }
    }

    disconnect() {
        if (this.closeTimer) {
            clearTimeout(this.closeTimer);
        }
        document.removeEventListener('click', this.handleOutsideClickBound);
        document.removeEventListener('touchstart', this.handleTouchStartBound);
        this.element.removeEventListener('mouseenter', this.handleMouseEnterBound);
        this.element.removeEventListener('mouseleave', this.handleMouseLeaveBound);
    }

    handleTouchStart(event) {
        if (!this.element.contains(event.target)) {
            this.closeNow();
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
