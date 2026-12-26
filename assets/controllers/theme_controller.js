import { Controller } from '@hotwired/stimulus';

const STORAGE_KEY = 'sanuvela_theme';

export default class extends Controller {
    static targets = ['sun', 'moon'];

    connect() {
        this.syncIcons();
    }

    toggle() {
        const isDark = document.documentElement.dataset.theme === 'dark';
        const nextTheme = isDark ? 'light' : 'dark';

        if (nextTheme === 'dark') {
            document.documentElement.dataset.theme = 'dark';
        } else {
            delete document.documentElement.dataset.theme;
        }

        try {
            localStorage.setItem(STORAGE_KEY, nextTheme);
        } catch {
            // Ignore storage errors in restricted contexts
        }

        this.syncIcons();
    }

    syncIcons() {
        const isDark = document.documentElement.dataset.theme === 'dark';

        if (this.hasSunTarget) {
            this.sunTarget.classList.toggle('d-none', !isDark);
        }
        if (this.hasMoonTarget) {
            this.moonTarget.classList.toggle('d-none', isDark);
        }

        this.element.setAttribute('aria-label', isDark ? 'Cambiar a modo claro' : 'Cambiar a modo noche');
        this.element.setAttribute('title', isDark ? 'Modo claro' : 'Modo noche');
    }
}
