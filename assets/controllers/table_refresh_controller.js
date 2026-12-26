import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['container', 'icon', 'button'];
    static values = {
        pageSize: { type: Number, default: 15 },
    };

    connect() {
        this.currentPage = 1;
        this.initPagination();
    }

    disconnect() {
        if (this.paginationFooter) {
            this.paginationFooter.remove();
            this.paginationFooter = null;
        }
    }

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
            this.initPagination();
        }
    }

    initPagination() {
        if (!this.hasContainerTarget) {
            return;
        }

        const tbody = this.containerTarget.querySelector('tbody');
        if (!tbody) {
            this.removePaginationFooter();
            return;
        }

        const rows = Array.from(tbody.querySelectorAll(':scope > tr'));
        const isEmptyState = rows.length === 1 && rows[0].querySelector('td[colspan]') !== null;

        if (isEmptyState || rows.length <= this.pageSizeValue) {
            rows.forEach((row) => {
                row.style.display = '';
            });
            this.removePaginationFooter();
            return;
        }

        const totalRows = rows.length;
        const totalPages = Math.ceil(totalRows / this.pageSizeValue);
        if (this.currentPage > totalPages) {
            this.currentPage = totalPages;
        }
        if (this.currentPage < 1) {
            this.currentPage = 1;
        }

        const startIndex = (this.currentPage - 1) * this.pageSizeValue;
        const endIndex = Math.min(startIndex + this.pageSizeValue, totalRows);

        rows.forEach((row, index) => {
            row.style.display = index >= startIndex && index < endIndex ? '' : 'none';
        });

        this.renderPaginationFooter(startIndex + 1, endIndex, totalRows, totalPages);
    }

    removePaginationFooter() {
        if (this.paginationFooter) {
            this.paginationFooter.remove();
            this.paginationFooter = null;
        }
    }

    renderPaginationFooter(from, to, totalRows, totalPages) {
        if (!this.paginationFooter) {
            this.paginationFooter = document.createElement('div');
            this.paginationFooter.className = 'card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center table-pagination-footer';
            this.paginationFooter.style.gap = '8px';
            this.element.appendChild(this.paginationFooter);
        }

        const pages = this.buildPageList(this.currentPage, totalPages);

        const buttonsHtml = pages.map((item) => {
            if (item === '...') {
                return '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
            const activeClass = item === this.currentPage ? ' active' : '';
            return `<li class="page-item${activeClass}"><button type="button" class="page-link" data-page="${item}">${item}</button></li>`;
        }).join('');

        this.paginationFooter.innerHTML = `
            <div class="small text-muted">
                Mostrando <strong class="text-dark">${from}</strong>–<strong class="text-dark">${to}</strong> de <strong class="text-dark">${totalRows}</strong> registros
            </div>
            <nav aria-label="Paginación de tabla">
                <ul class="pagination pagination-sm mb-0 flex-wrap">
                    <li class="page-item${this.currentPage === 1 ? ' disabled' : ''}">
                        <button type="button" class="page-link" data-page="${this.currentPage - 1}" ${this.currentPage === 1 ? 'disabled' : ''}>Anterior</button>
                    </li>
                    ${buttonsHtml}
                    <li class="page-item${this.currentPage === totalPages ? ' disabled' : ''}">
                        <button type="button" class="page-link" data-page="${this.currentPage + 1}" ${this.currentPage === totalPages ? 'disabled' : ''}>Siguiente</button>
                    </li>
                </ul>
            </nav>
        `;

        this.paginationFooter.querySelectorAll('button[data-page]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetPage = Number.parseInt(btn.dataset.page, 10);
                if (!Number.isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPages && targetPage !== this.currentPage) {
                    this.currentPage = targetPage;
                    this.initPagination();
                    this.element.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });
    }

    buildPageList(current, total) {
        if (total <= 7) {
            return Array.from({ length: total }, (_, i) => i + 1);
        }

        const pages = [1];
        const start = Math.max(2, current - 1);
        const end = Math.min(total - 1, current + 1);

        if (start > 2) {
            pages.push('...');
        }

        for (let p = start; p <= end; p++) {
            pages.push(p);
        }

        if (end < total - 1) {
            pages.push('...');
        }

        pages.push(total);
        return pages;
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
