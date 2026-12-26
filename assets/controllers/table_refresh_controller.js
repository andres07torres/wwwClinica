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

        const previousHtml = this.containerTarget.innerHTML;
        this.renderTableSkeleton();

        try {
            const response = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const freshContainer = doc.querySelector('[data-table-refresh-target="container"]');

            this.containerTarget.innerHTML = freshContainer ? freshContainer.innerHTML : previousHtml;
        } catch {
            this.containerTarget.innerHTML = previousHtml;
        } finally {
            if (this.hasIconTarget) {
                this.iconTarget.classList.remove('is-spinning');
            }
            if (this.hasButtonTarget) {
                this.buttonTarget.disabled = false;
            }
        }
    }

    renderTableSkeleton() {
        const tbody = this.containerTarget.querySelector('tbody');
        if (!tbody) {
            return;
        }

        const headerCols = this.containerTarget.querySelectorAll('thead th').length || 4;
        const widths = ['70%', '85%', '60%', '50%', '75%', '45%'];

        let rowsHtml = '';
        for (let r = 0; r < 5; r++) {
            rowsHtml += '<tr>';
            for (let c = 0; c < headerCols; c++) {
                const width = widths[(r + c) % widths.length];
                rowsHtml += `<td><span class="skeleton-box skeleton-line" style="width: ${width};"></span></td>`;
            }
            rowsHtml += '</tr>';
        }

        tbody.innerHTML = rowsHtml;
    }
}
