import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('confirmModal', {
    show: false,
    message: '',
    subtext: '',
    danger: true,
    _resolve: null,

    open(message, subtext = '', danger = true) {
        return new Promise((resolve) => {
            this.message = message;
            this.subtext = subtext;
            this.danger  = danger;
            this._resolve = resolve;
            this.show = true;
        });
    },

    confirm() {
        this.show = false;
        if (this._resolve) this._resolve(true);
    },

    cancel() {
        this.show = false;
        if (this._resolve) this._resolve(false);
    },
});

// Global helper: confirmAction('mensaje', formElement, 'subtexto opcional')
window.confirmAction = async function (message, form, subtext = '') {
    const ok = await Alpine.store('confirmModal').open(message, subtext);
    if (ok) form.submit();
};

Alpine.start();
