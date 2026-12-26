import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'alert',
        'email',
        'emailError',
        'password',
        'passwordError',
        'terms',
        'termsError',
        'forgotNotice',
        'meterBar',
    ];

    connect() {
        this.scheduleErrorAutoHide();
    }

    disconnect() {
        if (this.errorTimer) {
            clearTimeout(this.errorTimer);
        }
    }

    scheduleErrorAutoHide() {
        const hasVisibleErrors =
            this.hasAlertTarget ||
            this.element.querySelector('.invalid-feedback:not(.d-none), .is-invalid');

        if (!hasVisibleErrors) {
            return;
        }

        if (this.errorTimer) {
            clearTimeout(this.errorTimer);
        }

        this.errorTimer = setTimeout(() => {
            this.alertTargets.forEach((alert) => {
                alert.classList.add('d-none');
            });

            this.element.querySelectorAll('.invalid-feedback').forEach((feedback) => {
                feedback.classList.remove('d-block');
                feedback.classList.add('d-none');
            });

            this.element.querySelectorAll('.is-invalid').forEach((input) => {
                input.classList.remove('is-invalid');
            });
        }, 5000);
    }

    togglePassword(event) {
        const button = event.currentTarget;
        const inputId = button.dataset.targetId;
        const input = document.getElementById(inputId);

        if (!input) {
            return;
        }

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.textContent = isHidden ? 'Ocultar' : 'Mostrar';
        button.setAttribute('aria-label', isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña');
    }

    toggleForgot(event) {
        event.preventDefault();
        if (this.hasForgotNoticeTarget) {
            this.forgotNoticeTarget.classList.toggle('d-none');
        }
    }

    updateStrength() {
        if (!this.hasPasswordTarget || !this.hasMeterBarTarget) {
            return;
        }

        const value = this.passwordTarget.value;
        let score = 0;

        if (value.length >= 8) score += 1;
        if (/[A-Z]/.test(value)) score += 1;
        if (/\d/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;

        this.meterBarTargets.forEach((bar, index) => {
            bar.classList.toggle('is-active', index < score);
            bar.classList.toggle('is-strong', score === 4);
        });
    }

    validateLogin(event) {
        let valid = true;

        if (this.hasEmailTarget && this.hasEmailErrorTarget) {
            const email = this.emailTarget.value.trim();
            const emailOk = email.length > 0 && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            this.emailTarget.classList.toggle('is-invalid', !emailOk);
            this.emailErrorTarget.classList.toggle('d-none', emailOk);
            if (!emailOk) valid = false;
        }

        if (this.hasPasswordTarget && this.hasPasswordErrorTarget) {
            const passwordOk = this.passwordTarget.value.length > 0;
            this.passwordTarget.classList.toggle('is-invalid', !passwordOk);
            this.passwordErrorTarget.classList.toggle('d-none', passwordOk);
            if (!passwordOk) valid = false;
        }

        if (this.hasTermsTarget && this.hasTermsErrorTarget) {
            const termsOk = this.termsTarget.checked;
            this.termsTarget.classList.toggle('is-invalid', !termsOk);
            this.termsErrorTarget.classList.toggle('d-none', termsOk);
            if (!termsOk) valid = false;
        }

        if (!valid) {
            event.preventDefault();
            this.scheduleErrorAutoHide();
        }
    }

    validateRegister(event) {
        if (this.hasTermsTarget && this.hasTermsErrorTarget) {
            const termsOk = this.termsTarget.checked;
            this.termsTarget.classList.toggle('is-invalid', !termsOk);
            this.termsErrorTarget.classList.toggle('d-none', termsOk);
            if (!termsOk) {
                event.preventDefault();
                this.scheduleErrorAutoHide();
            }
        }
    }
}
