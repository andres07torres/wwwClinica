import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.update();
        this.timer = setInterval(() => this.update(), 15000);
    }

    disconnect() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    }

    update() {
        const now = new Date();
        const formatted = new Intl.DateTimeFormat('en-US', {
            timeZone: 'America/Guayaquil',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
        }).format(now);

        this.element.textContent = formatted;
    }
}
