document.addEventListener('alpine:init', () => {
    Alpine.data('toastHandler', () => ({
        toasts: [],

        add({ message, type = 'info', duration = 3000 }) {
            const id = Date.now() + Math.random();
            const toast = { id, message, type, show: true };

            this.toasts.push(toast);

            setTimeout(() => {
                toast.show = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }, duration);
        },
    }));
});

['success', 'error', 'info', 'warning'].forEach(type => {
    Livewire.on(type, (message) => {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message, type }
        }))
    })
})