import { Controller } from '@hotwired/stimulus';
import $ from 'jquery';

export default class extends Controller {
    static targets = ['input', 'results'];

    connect() {
        this.items = this.collectSidebarItems();
        this.activeIndex = -1;
        this.handleKeydownBound = this.handleGlobalKeydown.bind(this);
        this.handleOutsideClickBound = this.handleOutsideClick.bind(this);
        document.addEventListener('keydown', this.handleKeydownBound);
        document.addEventListener('click', this.handleOutsideClickBound);
    }

    disconnect() {
        document.removeEventListener('keydown', this.handleKeydownBound);
        document.removeEventListener('click', this.handleOutsideClickBound);
    }

    collectSidebarItems() {
        const sidebar = document.getElementById('appSidebar');
        if (!sidebar) {
            return [];
        }

        const collected = [];
        const dashboardLink = sidebar.querySelector('a.sidebar-link');
        if (dashboardLink) {
            collected.push({
                label: dashboardLink.textContent.trim(),
                group: 'Inicio',
                element: dashboardLink,
                collapseEl: null,
            });
        }

        sidebar.querySelectorAll('.sidebar-submenu').forEach((submenu) => {
            const trigger = sidebar.querySelector(`[data-target="#${submenu.id}"]`);
            const groupName = trigger ? trigger.querySelector('.sidebar-link-main span')?.textContent.trim() : '';

            submenu.querySelectorAll('.sidebar-sublink').forEach((link) => {
                collected.push({
                    label: link.textContent.trim(),
                    group: groupName || 'Módulo',
                    element: link,
                    collapseEl: submenu,
                });
            });
        });

        return collected;
    }

    normalize(text) {
        return text
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    search() {
        const query = this.normalize(this.inputTarget.value.trim());
        this.activeIndex = -1;

        if (!query) {
            this.hideResults();
            return;
        }

        const matches = this.items
            .filter((item) => this.normalize(`${item.label} ${item.group}`).includes(query))
            .slice(0, 8);

        this.renderResults(matches, query);
    }

    renderResults(matches) {
        this.currentMatches = matches;

        if (matches.length === 0) {
            this.resultsTarget.innerHTML =
                '<div class="topbar-search-empty">Sin coincidencias en los módulos.</div>';
            this.resultsTarget.classList.remove('d-none');
            return;
        }

        this.resultsTarget.innerHTML = matches
            .map(
                (item, index) => `
                <button type="button" class="topbar-search-item" data-index="${index}" data-action="click->topbar-search#selectFromClick">
                    <span class="topbar-search-item-label">${this.escapeHtml(item.label)}</span>
                    <span class="topbar-search-item-group">${this.escapeHtml(item.group)}</span>
                </button>`
            )
            .join('');

        this.resultsTarget.classList.remove('d-none');
    }

    selectFromClick(event) {
        const index = Number(event.currentTarget.dataset.index);
        if (this.currentMatches && this.currentMatches[index]) {
            this.activateItem(this.currentMatches[index]);
        }
    }

    onInputKeydown(event) {
        if (!this.currentMatches || this.currentMatches.length === 0) {
            if (event.key === 'Escape') {
                this.hideResults();
                this.inputTarget.blur();
            }
            return;
        }

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            this.activeIndex = (this.activeIndex + 1) % this.currentMatches.length;
            this.highlightActive();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            this.activeIndex = (this.activeIndex - 1 + this.currentMatches.length) % this.currentMatches.length;
            this.highlightActive();
        } else if (event.key === 'Enter') {
            event.preventDefault();
            const target = this.currentMatches[this.activeIndex >= 0 ? this.activeIndex : 0];
            if (target) {
                this.activateItem(target);
            }
        } else if (event.key === 'Escape') {
            this.hideResults();
            this.inputTarget.blur();
        }
    }

    highlightActive() {
        this.resultsTarget.querySelectorAll('.topbar-search-item').forEach((el, idx) => {
            el.classList.toggle('is-active', idx === this.activeIndex);
        });
    }

    activateItem(item) {
        this.hideResults();
        this.inputTarget.value = '';

        const sidebar = document.getElementById('appSidebar');
        if (sidebar && window.innerWidth < 992) {
            sidebar.classList.add('is-open');
            const backdrop = document.querySelector('[data-sidebar-target="backdrop"]');
            if (backdrop) {
                backdrop.classList.remove('d-none');
            }
        }

        if (item.collapseEl && !item.collapseEl.classList.contains('show')) {
            $(item.collapseEl).collapse('show');
        }

        setTimeout(() => {
            item.element.scrollIntoView({ block: 'center', behavior: 'smooth' });
            item.element.classList.add('is-highlighted');
            setTimeout(() => item.element.classList.remove('is-highlighted'), 1600);
        }, 120);

        const href = item.element.getAttribute('href');
        if (href && href !== '#') {
            window.location.href = href;
        }
    }

    hideResults() {
        this.resultsTarget.classList.add('d-none');
        this.currentMatches = [];
        this.activeIndex = -1;
    }

    handleGlobalKeydown(event) {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            this.inputTarget.focus();
            this.inputTarget.select();
        }
    }

    handleOutsideClick(event) {
        if (!this.element.contains(event.target)) {
            this.hideResults();
        }
    }

    escapeHtml(value) {
        return value
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
}
