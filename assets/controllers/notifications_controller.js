import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['badge', 'statusBadge', 'list', 'markAllBtn'];
    static values = {
        url: String,
        markReadUrl: String,
    };

    connect() {
        const cached = this.readCache();
        if (cached) {
            this.render(cached.total || 0, cached.items || []);
            return;
        }

        this.load();
    }

    async load(force = false) {
        if (!this.hasUrlValue) {
            return;
        }

        try {
            const response = await fetch(this.urlValue, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                return;
            }

            const data = await response.json();
            this.writeCache(data);
            this.render(data.total || 0, data.items || []);
        } catch {
            // Keep existing state on network failure
        }
    }

    readCache() {
        try {
            const raw = sessionStorage.getItem('sanuvela_notif_cache');
            if (!raw) {
                return null;
            }
            const parsed = JSON.parse(raw);
            if (Date.now() - parsed.ts > 20000) {
                return null;
            }
            return parsed.data;
        } catch {
            return null;
        }
    }

    writeCache(data) {
        try {
            sessionStorage.setItem('sanuvela_notif_cache', JSON.stringify({ ts: Date.now(), data }));
        } catch {
            // Ignore storage quota errors
        }
    }

    async markAllRead(event) {
        event.preventDefault();
        event.stopPropagation();
        await this.sendMarkRead('all');
    }

    async markOneRead(event) {
        event.preventDefault();
        event.stopPropagation();
        const key = event.currentTarget.dataset.notifKey;
        if (key) {
            await this.sendMarkRead(key);
        }
    }

    async sendMarkRead(key) {
        if (!this.hasMarkReadUrlValue) {
            return;
        }

        const body = new FormData();
        body.append('key', key);

        try {
            const response = await fetch(this.markReadUrlValue, {
                method: 'POST',
                body,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (response.ok) {
                try {
                    sessionStorage.removeItem('sanuvela_notif_cache');
                } catch {}
                await this.load(true);
            }
        } catch {
            // Ignore network error
        }
    }

    render(totalUnread, items) {
        if (this.hasBadgeTarget) {
            if (totalUnread > 0) {
                this.badgeTarget.textContent = totalUnread > 9 ? '9+' : String(totalUnread);
                this.badgeTarget.classList.remove('d-none');
            } else {
                this.badgeTarget.classList.add('d-none');
            }
        }

        if (this.hasMarkAllBtnTarget) {
            this.markAllBtnTarget.classList.toggle('d-none', totalUnread === 0);
        }

        if (this.hasStatusBadgeTarget) {
            this.statusBadgeTarget.textContent = totalUnread > 0 ? `${totalUnread} nuevas` : 'Al día';
            this.statusBadgeTarget.className = totalUnread > 0
                ? 'badge badge-clinic-warning'
                : 'badge badge-light text-muted border';
        }

        if (!this.hasListTarget) {
            return;
        }

        if (items.length === 0) {
            this.listTarget.innerHTML = `
                <div class="p-4 text-center text-muted small">
                    <div>No tienes notificaciones pendientes</div>
                </div>
            `;
            return;
        }

        const levelColors = {
            danger: '#ef4444',
            warning: '#f59e0b',
            info: '#0369a1',
        };

        this.listTarget.innerHTML = items.map((item) => {
            const dotColor = levelColors[item.level] || '#0369a1';
            const opacityStyle = item.isRead ? 'opacity: 0.65;' : '';
            const markBtn = item.isRead
                ? '<span class="small text-muted flex-shrink-0" style="font-size: 11px;">Leída</span>'
                : `<button type="button" class="btn btn-link btn-sm p-0 text-primary flex-shrink-0" style="font-size: 11px;" data-notif-key="${this.escapeHtml(item.key)}" data-action="click->notifications#markOneRead">Leída</button>`;

            return `
                <div class="d-flex align-items-start justify-content-between border-bottom py-2 px-3" style="gap: 8px; ${opacityStyle}">
                    <a href="${this.escapeHtml(item.url)}" class="d-flex align-items-start text-decoration-none flex-grow-1" style="gap: 10px; min-width: 0;">
                        <span class="rounded-circle mt-1 flex-shrink-0" style="width: 8px; height: 8px; background-color: ${dotColor};"></span>
                        <div class="text-truncate" style="min-width: 0;">
                            <div class="${item.isRead ? 'text-muted' : 'font-weight-bold text-dark'} small text-truncate">${this.escapeHtml(item.title)}</div>
                            <div class="text-muted" style="font-size: 11px;">${this.escapeHtml(item.detail)}</div>
                        </div>
                    </a>
                    ${markBtn}
                </div>
            `;
        }).join('');
    }

    escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = String(value ?? '');
        return div.innerHTML;
    }
}
