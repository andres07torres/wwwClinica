import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['input', 'preview', 'placeholder'];

    change() {
        const file = this.hasInputTarget ? this.inputTarget.files?.[0] : null;
        if (!file || !this.hasPreviewTarget) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            this.previewTarget.src = event.target?.result || '';
            this.previewTarget.classList.remove('d-none');
            if (this.hasPlaceholderTarget) {
                this.placeholderTarget.classList.add('d-none');
            }
        };
        reader.readAsDataURL(file);
    }
}
