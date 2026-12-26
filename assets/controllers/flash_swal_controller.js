import { Controller } from '@hotwired/stimulus';
import Swal from 'sweetalert2';

export default class extends Controller {
    connect() {
        const alerts = this.element.querySelectorAll(
            '.alert.alert-success, .alert.alert-danger, .alert.alert-warning, .alert.alert-info'
        );

        if (alerts.length === 0) {
            return;
        }

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4500,
            timerProgressBar: true,
            background: isDark ? '#0f172a' : '#ffffff',
            color: isDark ? '#f1f5f9' : '#0f172a',
            didOpen: (toastEl) => {
                toastEl.addEventListener('mouseenter', Swal.stopTimer);
                toastEl.addEventListener('mouseleave', Swal.resumeTimer);
            },
        });

        alerts.forEach((alertEl) => {
            const clone = alertEl.cloneNode(true);
            clone.querySelectorAll('button, .close').forEach((btn) => btn.remove());
            const text = clone.textContent.replace(/\s+/g, ' ').trim();

            if (!text) {
                return;
            }

            let icon = 'info';
            if (alertEl.classList.contains('alert-success')) {
                icon = 'success';
            } else if (alertEl.classList.contains('alert-danger')) {
                icon = 'error';
            } else if (alertEl.classList.contains('alert-warning')) {
                icon = 'warning';
            }

            alertEl.remove();
            toast.fire({ icon, title: text });
        });
    }
}
